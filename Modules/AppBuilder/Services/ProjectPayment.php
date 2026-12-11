<?php

namespace Modules\AppBuilder\Services;

use App\Builders\KashierCheckoutBuilder;
use App\Models\Currency;
use App\Support\AdminRecipients;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\AppBuilder\Models\BuilderProject;
use RuntimeException;

/** Kashier checkout for the current quote, and moving a paid project into the worker's queue. */
class ProjectPayment
{
    /** The start of the payment reference when an admin marks a price as paid by hand (no money came through us). */
    public const ADMIN_REFERENCE = 'admin-';

    public const ORDER_PREFIX = 'bld_';

    /** The order id marks a feasibility study bought on its own instead of a quote version. */
    private const STUDY_ORDER = 'study';

    /** The order id marks the fee for inspecting a project the customer brought. */
    private const INSPECTION_ORDER = 'inspect';

    /** The order id marks a payment for requests from the list, followed by their ids. */
    private const REQUESTS_ORDER = 'r';

    /** @param array{client_name: string, client_email: string, client_whatsapp: string, share?: int|null} $client */
    public function paymentUrl(BuilderProject $project, array $client): string
    {
        $due = $this->amountDue($project, (int) ($client['share'] ?? 100));
        unset($client['share']);
        $project->update($client + ['payment_due' => $due]);

        // the quote version rides in the order id, so paying an old price never starts a build
        return $this->checkout($project, $due, $project->id.'-'.$project->quote_version);
    }

    /** @param array{client_name: string, client_email: string, client_whatsapp: string} $client */
    public function studyPaymentUrl(BuilderProject $project, array $client): string
    {
        $project->update($client);

        return $this->checkout($project, Study\FeasibilityStudy::price(), $project->id.'-'.self::STUDY_ORDER);
    }

    /**
     * One payment for the requests the customer ticked in the list; their ids ride in the order id.
     *
     * @param  array{client_name: string, client_email: string, client_whatsapp: string}  $client
     * @param  \Illuminate\Support\Collection<int, \Modules\AppBuilder\Models\BuilderRequest>  $requests
     */
    public function requestsPaymentUrl(BuilderProject $project, array $client, \Illuminate\Support\Collection $requests): string
    {
        $project->update($client);

        return $this->checkout($project, (float) $requests->sum('amount'), $project->id.'-'.self::REQUESTS_ORDER.$requests->pluck('id')->implode('x'));
    }

    /** @param array{client_name: string, client_email: string, client_whatsapp: string} $client */
    public function inspectionPaymentUrl(BuilderProject $project, array $client): string
    {
        $project->update($client);

        return $this->checkout($project, ProjectInspection::price(), $project->id.'-'.self::INSPECTION_ORDER);
    }

    /** The project id when the payment was an inspection fee, otherwise null. */
    public function parseInspectionOrder(string $merchantOrderId): ?int
    {
        return preg_match('/^'.self::ORDER_PREFIX.'(\d+)-'.self::INSPECTION_ORDER.'_/', $merchantOrderId, $m) ? (int) $m[1] : null;
    }

    /** @return array{0: int, 1: list<int>}|null the project id and the paid request ids, for a payment of requests */
    public function parseRequestsOrder(string $merchantOrderId): ?array
    {
        if (! preg_match('/^'.self::ORDER_PREFIX.'(\d+)-'.self::REQUESTS_ORDER.'([\dx]+)_/', $merchantOrderId, $m)) {
            return null;
        }

        return [(int) $m[1], array_map('intval', array_filter(explode('x', $m[2])))];
    }

    private function checkout(BuilderProject $project, float $amount, string $invoiceId): string
    {
        // the gateway converts with our own rates; an unknown currency would be charged as EGP
        if ($project->currency !== 'EGP' && ! Currency::where('currency', $project->currency)->exists()) {
            throw new RuntimeException("No exchange rate for {$project->currency}");
        }

        $url = KashierCheckoutBuilder::make()
            ->forAmount($amount, $project->currency)
            ->forGuest($project->client_name, $project->client_email, self::ORDER_PREFIX.$project->id)
            ->withSource('app-builder', self::ORDER_PREFIX)
            ->withMetadata(['invoice_id' => $invoiceId])
            ->withRoutes(
                success: route('builder.show', $project),
                failure: route('builder.show', $project),
                webhook: route('builder.webhook'),
            )
            ->build();
        // the webhook pays exactly this link's amount, so an older, cheaper link can never pay a bigger price
        app(PaymentOrders::class)->record($project, $url, $amount, $invoiceId);

        return $url;
    }

    /** @return array{0: int, 1: int, 2: bool}|null project id, quote version (0 for a study) and whether it paid the study */
    public function parseOrderId(string $merchantOrderId): ?array
    {
        if (! preg_match('/^'.self::ORDER_PREFIX.'(\d+)-(\d+|'.self::STUDY_ORDER.')_/', $merchantOrderId, $m)) {
            return null;
        }
        $study = $m[2] === self::STUDY_ORDER;

        return [(int) $m[1], $study ? 0 : (int) $m[2], $study];
    }

    public function __construct(private readonly BuilderReferral $referral, private readonly OriginalFiles $originals) {}

    /** $amount is what this payment really paid (the link's own amount); without it, the open price is assumed. */
    public function markPaid(BuilderProject $project, int $quoteVersion, ?string $transactionId, ?float $amount = null): bool
    {
        // the gateway may send the same payment twice; a known transaction is never counted again
        if ($transactionId !== null && $transactionId === $project->payment_reference) {
            return false;
        }
        if ($project->quote_version === $quoteVersion && $project->hasBalanceDue()) {
            return $this->markBalancePaid($project, $transactionId, $amount);
        }
        if ($project->status !== BuilderProject::QUOTED || $project->quote_version !== $quoteVersion) {
            Log::warning('App builder: payment for a quote that is not open', ['project_id' => $project->id, 'quote_version' => $quoteVersion, 'transaction' => $transactionId]);

            return false;
        }

        $paid = $amount ?? $this->paidNow($project);
        $this->queue($project, [
            'paid_total' => (float) $project->paid_total + $paid,
            'quote_paid' => $paid,
            'payment_reference' => $transactionId,
        ]);
        $this->referral->recordEarning($project, $paid);
        $this->tellOwner($project, 'Paid: '.$project->title.' ('.$paid.' of '.$project->amount.' '.$project->currency.')');
        if ($project->needsDesign()) {
            $this->tellOwner($project, 'Design needed: '.$project->title.'. Add the Figma link on the admin page to start the build.');
        }
        // the project joins the payer's account (opened for them if needed) and the link goes to their email
        app(ProjectAccount::class)->afterPayment($project->refresh());
        // the payment is an invoice in that account, partly paid when this was a deposit
        app(PaymentInvoices::class)->quotePaid($project->refresh(), $paid);

        return true;
    }

    /**
     * The owner marks the open price as paid (paid by hand, or a test): the whole quote, or the rest after a deposit.
     * It then runs the same steps as a gateway payment.
     */
    public function markPaidByAdmin(BuilderProject $project, int $adminId): bool
    {
        $due = $this->openAmount($project);
        if ($due === null) {
            return false;
        }

        Log::info('App builder: marked paid by an admin', ['project_id' => $project->id, 'admin_id' => $adminId]);

        return $this->payOutsideGateway($project, $due, self::ADMIN_REFERENCE.$adminId.'-'.now()->timestamp);
    }

    /** What can be paid now in full: the open quote, or the rest after a deposit. Null when nothing is open. */
    public function openAmount(BuilderProject $project): ?float
    {
        if ($project->hasBalanceDue()) {
            return $project->balanceDue();
        }

        return $project->status === BuilderProject::QUOTED && ! $project->free_fix ? (float) $project->amount : null;
    }

    /** A payment made without the card gateway (the wallet, or the owner by hand) runs the same steps as a card payment. */
    public function payOutsideGateway(BuilderProject $project, float $due, string $reference): bool
    {
        $project->update(['payment_due' => $due]);

        return $this->markPaid($project, $project->quote_version, $reference, $due);
    }

    /**
     * The work turned out bigger than the price: the owner asks for more, up to the top of the range the customer saw.
     * It becomes the rest to pay, and the files open once it is paid. Returns what was added (0 when nothing can be).
     */
    public function askForMore(BuilderProject $project, float $extra): float
    {
        $room = round((float) $project->price_max - (float) $project->amount, 2);
        if ($project->status === BuilderProject::QUOTED || (float) $project->quote_paid <= 0 || $room <= 0 || $extra <= 0) {
            return 0.0;
        }

        $added = min($extra, $room);
        $project->update(['amount' => (float) $project->amount + $added, 'payment_due' => 0]);
        $project->messages()->create([
            'role' => \Modules\AppBuilder\Models\BuilderMessage::TEAM,
            'content' => __('builder.extra_asked', ['amount' => number_format($added, 2).' '.$project->currency], $project->customerLanguage()),
        ]);

        return $added;
    }

    /** The rest of a quote after a deposit: the files are handed over once it is paid. */
    private function markBalancePaid(BuilderProject $project, ?string $transactionId, ?float $amount): bool
    {
        $paid = min($amount ?? $this->paidNow($project), $project->balanceDue());
        $project->update([
            'paid_total' => (float) $project->paid_total + $paid,
            'quote_paid' => (float) $project->quote_paid + $paid,
            'payment_reference' => $transactionId,
            'payment_due' => 0,
        ]);
        $this->referral->recordEarning($project, $paid);
        $this->tellOwner($project, 'Balance paid: '.$project->title.' ('.$paid.' '.$project->currency.')');
        app(PaymentInvoices::class)->quotePaid($project->refresh(), $paid);

        return true;
    }

    /** The first payment of a quote may be a share of it; later payments pay what is left. */
    private function amountDue(BuilderProject $project, int $share): float
    {
        if ($project->hasBalanceDue()) {
            return $project->balanceDue();
        }

        return $share >= 100 ? (float) $project->amount : max(1.0, ceil((float) $project->amount * $share / 100));
    }

    /** What the customer's payment link was for; an old link without one paid the whole quote. */
    private function paidNow(BuilderProject $project): float
    {
        return (float) $project->payment_due > 0 ? (float) $project->payment_due : (float) $project->amount;
    }

    /** A free bug fix skips the gateway. The owner hears about every one, so a change passed off as a fix is seen. */
    public function startFreeFix(BuilderProject $project): bool
    {
        if ($project->status !== BuilderProject::QUOTED || ! $project->free_fix) {
            return false;
        }

        $this->queue($project, ['free_fixes_used' => $project->free_fixes_used + 1]);
        $this->tellOwner($project, 'Free fix started: '.$project->title.' (fix '.$project->free_fixes_used.')');

        return true;
    }

    /**
     * The first small program of an invited customer: no payment, a small spending cap, and the owner still approves
     * it. The account row is locked, so two chats sent at the same moment cannot both take the one free build.
     */
    public function startFreeBuild(BuilderProject $project, \App\Models\User $user, string $ip, string $userAgent): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($project, $user, $ip, $userAgent): bool {
            $locked = \App\Models\User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $free = app(InvitedFreeBuild::class);
            if (! $free->availableTo($project->refresh(), $locked, $ip, $userAgent)) {
                return false;
            }

            $this->queue($project, [
                'free_build' => true,
                'user_id' => $project->user_id ?? $locked->id,
                'budget_usd' => min((float) $project->budget_usd, (float) config('builder.free_build.budget_usd')),
            ]);
            $inviter = \App\Models\User::find($project->referrer_user_id);
            $this->tellOwner($project, 'Free first build (invited by #'.$inviter?->id.' '.$inviter?->name.'): '.$project->title);

            return true;
        });
    }

    private function queue(BuilderProject $project, array $extra): void
    {
        $this->queueWithoutAsking($project, $extra);
        // a new project waits for the owner, who reads the brief from the alert and approves it
        if ($project->refresh()->waitsForOwner()) {
            $this->tellOwner($project, 'New project to approve: '.$project->title.' ('.$project->amount.' '.$project->currency.')', route('admin.builder.show', $project).'#approve', app(OwnerApprovals::class)->projectCard($project));
        }
    }

    private function queueWithoutAsking(BuilderProject $project, array $extra): void
    {
        $project->update($extra + [
            // a project with a paid design waits for the designer before it goes to the worker
            'status' => $project->needsDesign() ? BuilderProject::DESIGNING : BuilderProject::QUEUED,
            'paid_at' => now(),
            'attempts' => 0,
            'progress_step' => null,
            'progress_file' => null,
            'progress_percent' => 0,
            'progress_phases' => null,
            'job_cost_usd' => 0,
            'progress_note' => null,
            'error' => null,
            // design pictures were sent as smaller previews: the build waits a while for the originals
            'originals_due_at' => $this->originals->dueAt($project),
        ]);
    }

    /**
     * The owner hears by mail and by a push to their phone, which opens the page to act on ($url, the project's admin
     * page by default). A mail or push problem must never undo a payment or a delivery.
     */
    public function tellOwner(BuilderProject $project, string $line, ?string $url = null, ?array $card = null): void
    {
        // outside work has its own alerts (IntakeAlerts), with no mail
        if ($project->isOutsideWork()) {
            return;
        }
        app(OwnerAlerts::class)->send($project, $line, $url, $card);
        try {
            Mail::raw($line."\n".route('builder.show', $project), fn ($mail) => $mail->to(AdminRecipients::emails())->subject('App builder: '.$line));
        } catch (\Throwable $e) {
            Log::warning('App builder: owner mail failed', ['project_id' => $project->id, 'error' => $e->getMessage()]);
        }
    }
}
