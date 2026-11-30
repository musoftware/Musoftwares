<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Helpers\FinanceHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BalanceService;
use App\Services\ReferralService;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The app's invite tab: the two links with a ready message for each, and what they have earned. */
class ReferralApiController extends Controller
{
    private const PEOPLE = 20;

    public function __invoke(Request $request, ReferralService $referrals, BalanceService $balances): JsonResponse
    {
        $user = $request->user();
        // the same as opening the website's invite page: the account gets its link if it has none
        $referral = $referrals->ensureReferralSystemActive($user);
        $link = route('ref', $referral->slug ?: $referral->key);

        $percent = round(($user->getAffiliateCommissionPercentage() - 1) * 100).'%';
        $aiShare = round((float) config('builder.referral.share') * 100).'%';
        $appUrl = route('download-app');

        return response()->json([
            'links' => [
                $this->link('site', 'your_link', $link, 'message_site', __('client_rewards.referrals.commission', ['percent' => $percent])),
                $this->link('ai', 'ai_link', $link.'/ai', 'message_ai', __('client_rewards.referrals.ai_commission', ['percent' => $aiShare])),
            ],
            'app_share' => [
                'url' => $link,
                'download_url' => $appUrl,
                'messages' => collect(['ar', 'en'])
                    ->mapWithKeys(fn (string $locale) => [$locale => __('mobile_app.invite.message_app', ['url' => $link, 'app_url' => $appUrl], $locale)])
                    ->all(),
            ],
            'qr_png_base64' => $this->qrBase64($link),
            'views' => (int) $referral->views,
            // withdrawing, the short name and the full list stay on the website
            'withdraw_url' => route('financial.withdrawals'),
            'website_url' => route('referrals.index'),
            'earnings' => [
                'total' => $this->money($user, $referrals->calculateTotalCommissionForReferrer($user)),
                'pending' => $this->money($user, (float) ($user->pending_commission ?? 0)),
                'available' => $this->money($user, $balances->availableEarnedBalance($user)),
                'paid_out' => $this->money($user, (float) ($user->withdrawn_commission ?? 0)),
            ],
        ] + $this->people($user, $referrals));
    }

    /** @return array<string, mixed> */
    private function link(string $kind, string $title, string $url, string $message, string $note): array
    {
        return [
            'kind' => $kind,
            'title' => __('client_rewards.referrals.'.$title),
            'url' => $url,
            // both languages, because the friend may not read the language the app is in
            'messages' => collect(['ar', 'en'])
                ->mapWithKeys(fn (string $locale) => [$locale => __('mobile_app.invite.'.$message, ['url' => $url], $locale)])
                ->all(),
            'note' => $note,
        ];
    }

    /**
     * The newest people who signed up from the link. Only names and what they brought: never their contacts.
     *
     * @return array{people_count: int, people: list<array<string, mixed>>}
     */
    private function people(User $user, ReferralService $referrals): array
    {
        $page = $user->my_ref_users()->whereNotNull('email_verified_at')->latest('id')->paginate(self::PEOPLE);
        $earned = $referrals->calculateCommissionByUserId($user, $page);

        return [
            'people_count' => $page->total(),
            'people' => $page->getCollection()->map(fn (User $person) => [
                'name' => $person->name,
                'joined' => $person->created_at?->format('Y-m-d'),
                'earned' => $this->money($user, (float) ($earned[$person->id] ?? 0)),
            ])->values()->all(),
        ];
    }

    private function money(User $user, float $amount): string
    {
        return FinanceHelper::instance()->format_money($amount, $user->currency_id ?: 1);
    }

    private function qrBase64(string $url): ?string
    {
        try {
            $png = (new PngWriter())->write(QrCode::create($url)->setSize(320)->setMargin(12))->getString();

            return base64_encode($png);
        } catch (\Throwable) {
            return null;
        }
    }
}
