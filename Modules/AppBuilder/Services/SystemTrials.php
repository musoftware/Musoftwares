<?php

namespace Modules\AppBuilder\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Modules\AppBuilder\Models\SystemTrial;

/**
 * 24-hour trials of our ready systems. A signed-in visitor asks from the system's /services page; the worker PC
 * (which always calls the site, never the other way) installs the system with its demo data, publishes it on its
 * own address and reports the link. The worker keeps a trial only while the site lists it, so ending it here
 * (by time or by the owner) removes it there.
 */
class SystemTrials
{
    public const HOURS = 24;

    /** Trials one account may start in 30 days (failed ones do not count). */
    public const PER_MONTH = 3;

    /**
     * The /services page => the ready program on the worker PC (deploy\starters.json there) and the demo account
     * to sign in with. Every demo account in a trial gets the trial's own password. A system with several roles lists
     * them in `accounts` (role => email); `app` is the path of its phone app inside the trial; `note` names a line
     * the live trial page shows (builder.system_trial.notes.*).
     */
    public const CATALOG = [
        'workshop-system' => ['starter' => 'auto-care', 'login' => 'owner@autocare.test'],
        'clinic-system' => ['starter' => 'clinic-book', 'login' => 'owner@clinic.test'],
        'coffee-shop-system' => ['starter' => 'coffee-shop', 'login' => 'owner@coffee.test'],
        'dental-clinic-system' => ['starter' => 'dental-clinic', 'login' => 'owner@dental.test'],
        'education-center-system' => ['starter' => 'education-center', 'login' => 'owner@education.test'],
        'gym-system' => ['starter' => 'gym-club', 'login' => 'owner@gymclub.test'],
        'lab-system' => ['starter' => 'lab-center', 'login' => 'owner@lab.test'],
        'mobile-shop-system' => ['starter' => 'mobile-shop', 'login' => 'admin@shop.test'],
        'nursery-system' => ['starter' => 'nursery-kids', 'login' => 'owner@nursery.test'],
        'pharmacy-system' => ['starter' => 'pharmacy-shop', 'login' => 'admin@pharmacy.test'],
        'real-estate-system' => ['starter' => 'real-estate-office', 'login' => 'admin@office.test'],
        'restaurant-pos-system' => ['starter' => 'restaurant-pos', 'login' => 'owner@restaurant.test'],
        'salon-system' => ['starter' => 'salon-shop', 'login' => 'owner@salon.test'],
        'supermarket-system' => ['starter' => 'supermarket-pos', 'login' => 'admin@market.test'],
        'wholesale-system' => ['starter' => 'wholesale-distribution', 'login' => 'admin@wholesale.test'],
        'fleet-system' => ['starter' => 'fleet-management', 'login' => 'admin@fleet.test'],
        'crm-accounting-system' => ['starter' => 'crm-accounting', 'login' => 'admin@crm.test'],
        'travel-agency-system' => ['starter' => 'crm-travel', 'login' => 'admin@travel.test'],
        'contracting-system' => ['starter' => 'construction-projects', 'login' => 'admin@construction.test'],
        'law-office-system' => ['starter' => 'law-firm', 'login' => 'admin@law.test'],
        'private-school-system' => ['starter' => 'private-school', 'login' => 'admin@school.test'],
        // Node.js and MySQL. The trial also serves the student phone app built for the browser at /app/.
        'teachers-video-platform' => [
            'starter' => 'teachers-platform', 'login' => 'student@hessa.test', 'app' => '/app/',
            'accounts' => ['student' => 'student@hessa.test', 'teacher' => 'teacher@hessa.test', 'owner' => 'admin@hessa.test'],
        ],
        // Node.js and MySQL. A trial has no AI key of ours: the visitor adds their own (owner's choice, 2026-12-02).
        'ai-chatbot-system' => [
            'starter' => 'ai-chatbot', 'login' => 'admin@raddad.test', 'note' => 'own_ai_key',
            'accounts' => ['owner' => 'admin@raddad.test', 'agent' => 'sara@raddad.test'],
        ],
    ];

    /** A request nobody picked up in this time (the PC is off or full all day) is closed, so the visitor may ask again. */
    private const WAIT_HOURS = 6;

    /** Installing takes a few minutes; one still starting after this was lost with a worker restart. */
    private const START_MINUTES = 40;

    public function offers(string $productSlug): bool
    {
        return isset(self::CATALOG[$productSlug]);
    }

    /** @return array<string, string> role => demo email, when the system has more than one kind of account */
    public function accounts(string $productSlug): array
    {
        return self::CATALOG[$productSlug]['accounts'] ?? [];
    }

    /** A line the live trial page shows for this system, or null. */
    public function note(string $productSlug): ?string
    {
        $key = self::CATALOG[$productSlug]['note'] ?? null;

        return $key ? __('builder.system_trial.notes.'.$key) : null;
    }

    /** The phone app inside a live trial, for systems that come with one. */
    public function appUrl(SystemTrial $trial): ?string
    {
        $path = self::CATALOG[$trial->product_slug]['app'] ?? null;

        return $path && $trial->url ? rtrim($trial->url, '/').$path : null;
    }

    /** The account's trial of this system that is still open, or its latest one. */
    public function latest(User $user, string $productSlug): ?SystemTrial
    {
        return SystemTrial::where('user_id', $user->id)->where('product_slug', $productSlug)->latest('id')->first();
    }

    /** Why this account cannot start a trial now (a translation key), or null when it can. */
    public function refusal(User $user, string $productSlug): ?string
    {
        $this->closeStale();
        $trials = SystemTrial::where('user_id', $user->id);
        if ($trials->clone()->get()->contains(fn (SystemTrial $trial) => $trial->isOpen())) {
            return 'one_at_a_time';
        }
        $recent = $trials->clone()->where('created_at', '>=', now()->subDays(30))->where('status', '!=', SystemTrial::FAILED)->count();

        return ! $this->offers($productSlug) ? 'not_offered' : ($recent >= self::PER_MONTH ? 'monthly_limit' : null);
    }

    public function request(User $user, string $productSlug, Request $request): SystemTrial
    {
        return SystemTrial::create([
            'user_id' => $user->id,
            'product_slug' => $productSlug,
            'starter' => self::CATALOG[$productSlug]['starter'],
            'status' => SystemTrial::REQUESTED,
            'login_email' => self::CATALOG[$productSlug]['login'],
            'locale' => app()->getLocale() === 'en' ? 'en' : 'ar',
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);
    }

    /**
     * What the worker should do: start the waiting trials (oldest first) and keep these running. Anything it runs
     * that is not on the keep list is removed there.
     *
     * @return array{start: Collection<int, array>, keep: Collection<int, array>}
     */
    public function forWorker(): array
    {
        $this->closeStale();
        $row = fn (SystemTrial $trial) => ['uuid' => $trial->uuid, 'starter' => $trial->starter, 'status' => $trial->status, 'expires_at' => $trial->expires_at?->toIso8601String()];

        return [
            'start' => SystemTrial::where('status', SystemTrial::REQUESTED)->oldest('id')->get()->map($row)->values(),
            'keep' => SystemTrial::whereIn('status', [SystemTrial::STARTING, SystemTrial::LIVE])->oldest('id')->get()
                ->filter(fn (SystemTrial $trial) => $trial->isOpen())->map($row)->values(),
        ];
    }

    public function starting(SystemTrial $trial): bool
    {
        return $this->move($trial, [SystemTrial::REQUESTED], ['status' => SystemTrial::STARTING]);
    }

    public function started(SystemTrial $trial, string $url, string $password, int $minutes): bool
    {
        $moved = $this->move($trial, [SystemTrial::REQUESTED, SystemTrial::STARTING], [
            'status' => SystemTrial::LIVE, 'url' => $url, 'password' => Crypt::encryptString($password),
            'started_at' => now(), 'expires_at' => now()->addMinutes(min($minutes, self::HOURS * 60)),
        ]);
        if ($moved) {
            app(SystemTrialAlerts::class)->live($trial->refresh());
        }

        return $moved;
    }

    public function failed(SystemTrial $trial, string $reason): bool
    {
        return $this->move($trial, SystemTrial::OPEN, ['status' => SystemTrial::FAILED, 'failure' => mb_substr($reason, 0, 500), 'ended_at' => now()]);
    }

    /** The owner ends a trial early; the worker removes it on its next look. */
    public function end(SystemTrial $trial): bool
    {
        return $this->move($trial, SystemTrial::OPEN, ['status' => SystemTrial::ENDED, 'ended_at' => now()]);
    }

    /**
     * A query update, so two calls never both win. It skips the model's casts, hence the encryptString above.
     *
     * @param  list<string>  $from
     */
    private function move(SystemTrial $trial, array $from, array $changes): bool
    {
        return SystemTrial::whereKey($trial->id)->whereIn('status', $from)->update($changes + ['updated_at' => now()]) === 1;
    }

    /** Closes requests nobody took, starts that never finished, and live trials whose day is over. */
    private function closeStale(): void
    {
        SystemTrial::where('status', SystemTrial::REQUESTED)->where('created_at', '<', now()->subHours(self::WAIT_HOURS))
            ->update(['status' => SystemTrial::FAILED, 'failure' => 'not picked up: the worker PC was off or full', 'ended_at' => now()]);
        SystemTrial::where('status', SystemTrial::STARTING)->where('updated_at', '<', now()->subMinutes(self::START_MINUTES))
            ->update(['status' => SystemTrial::FAILED, 'failure' => 'did not finish starting', 'ended_at' => now()]);
        SystemTrial::where('status', SystemTrial::LIVE)->where('expires_at', '<=', now())
            ->update(['status' => SystemTrial::ENDED, 'ended_at' => now()]);
    }
}
