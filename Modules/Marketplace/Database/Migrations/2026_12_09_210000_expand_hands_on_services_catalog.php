<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Marketplace\Database\Seeders\HandsOnServices;
use Modules\Marketplace\Models\Service;
use Spatie\Permission\Models\Role;

/**
 * Expands the hands-on marketplace catalog with 8 more programming services that AI cannot do
 * (Gulf/international gateways, DB recovery, WhatsApp API, shipping APIs, POS/ZKTeco hardware,
 * AI-built project rescue, live security audit, OAuth & push notifications). Idempotent.
 */
return new class extends Migration
{
    private const ADDED_SLUGS = [
        'connect-gulf-international-payment-gateway',
        'database-recovery-repair-backups',
        'whatsapp-business-api-meta-setup',
        'shipping-courier-api-integration',
        'pos-hardware-zkteco-integration',
        'rescue-ai-built-project',
        'live-security-audit-pentest',
        'oauth-push-notifications-setup',
    ];

    public function up(): void
    {
        $owner = $this->ownerId();
        if ($owner === null) {
            Log::warning('Expanded marketplace catalog not installed: no owner found.');

            return;
        }

        $added = HandsOnServices::install($owner);
        Log::info('Expanded marketplace catalog installed.', ['owner_id' => $owner, 'added' => $added]);
    }

    public function down(): void
    {
        Service::whereIn('slug', self::ADDED_SLUGS)->get()->each->delete();
    }

    private function ownerId(): ?int
    {
        $mostServices = Service::withTrashed()
            ->select('seller_id', DB::raw('count(*) as total'))
            ->groupBy('seller_id')
            ->orderByDesc('total')
            ->value('seller_id');

        if ($mostServices) {
            return (int) $mostServices;
        }

        return Role::where('name', 'admin')->exists() ? User::role('admin')->orderBy('id')->value('id') : null;
    }
};
