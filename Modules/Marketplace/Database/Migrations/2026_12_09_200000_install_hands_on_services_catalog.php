<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Marketplace\Database\Seeders\HandsOnServices;
use Modules\Marketplace\Models\Service;
use Spatie\Permission\Models\Role;

/**
 * One-time catalog change (owner, 2026-12-09): the old marketplace services are suspended (the admin
 * can bring any back) and the cheap hands-on services from HandsOnServices take their place, owned by
 * the user who owned most of the old ones, else the first admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        $owner = $this->ownerId();
        if ($owner === null) {
            Log::warning('Marketplace catalog not installed: no owner found (no services and no admin user).');

            return;
        }

        $added = HandsOnServices::install($owner);
        Log::info('Marketplace catalog installed.', ['owner_id' => $owner, 'added' => $added]);
    }

    public function down(): void
    {
        HandsOnServices::uninstall();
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
