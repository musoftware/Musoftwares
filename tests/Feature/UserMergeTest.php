<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\User;
use App\Services\UserMergeService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserMergeTest extends TestCase
{
    use RefreshDatabase;

    private UserMergeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->service = app(UserMergeService::class);
    }

    public function test_preview_reports_conflicts_and_counts_but_writes_nothing(): void
    {
        $survivor = User::factory()->create(['name' => 'Hossam', 'email' => 'a@example.com']);
        $duplicate = User::factory()->create(['name' => 'Hossam S', 'email' => 'b@example.com']);

        DB::table('transactions')->insert([
            'user_id' => $duplicate->id,
            'amount' => 100.0,
            'type' => 'received',
            'currency_id' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $snapshot = [
            'users' => User::count(),
            'txns' => DB::table('transactions')->count(),
            'dupe_name' => $duplicate->fresh()->name,
        ];

        $preview = $this->service->preview($survivor->id, $duplicate->id);

        $this->assertSame($preview['survivor']['id'], $survivor->id);
        $this->assertSame($preview['duplicate']['id'], $duplicate->id);
        $this->assertArrayHasKey('name', $preview['field_conflicts']);
        $this->assertSame(1, $preview['child_counts']['transactions.user_id'] ?? null);

        $this->assertSame($snapshot['users'], User::count());
        $this->assertSame($snapshot['txns'], DB::table('transactions')->count());
        $this->assertSame($snapshot['dupe_name'], $duplicate->fresh()->name);
    }

    public function test_merge_reassigns_child_rows_and_soft_deletes_duplicate(): void
    {
        $survivor = User::factory()->create(['name' => 'S', 'email' => 's@example.com']);
        $duplicate = User::factory()->create(['name' => 'D', 'email' => 'd@example.com']);

        $txnId = DB::table('transactions')->insertGetId([
            'user_id' => $duplicate->id,
            'amount' => 50.0,
            'type' => 'received',
            'currency_id' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->service->merge($survivor->id, $duplicate->id, ['name' => 'survivor'], 0);

        $this->assertDatabaseHas('transactions', ['id' => $txnId, 'user_id' => $survivor->id]);

        $trashed = User::withTrashed()->find($duplicate->id);
        $this->assertNotNull($trashed->deleted_at);
        $this->assertSame($survivor->id, $trashed->merged_into_user_id);

        $this->assertDatabaseHas('admin_audit_logs', [
            'action' => 'users.merged',
            'actor_user_id' => 0,
            'target_id' => $survivor->id,
        ]);
    }

    public function test_merge_skips_unique_collisions_without_throwing(): void
    {
        $survivor = User::factory()->create(['name' => 'S', 'email' => 's@example.com']);
        $duplicate = User::factory()->create(['name' => 'D', 'email' => 'd@example.com']);

        // If a (project_id, user_id) UNIQUE exists, rows must be skipped, not crashing the merge.
        $projectId = DB::table('projects')->insertGetId([
            'user_id' => $survivor->id,
            'project_name' => 'Shared',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        Schema::table('projects', function ($table) {
            $table->unique(['project_name', 'user_id']);
        });

        DB::table('projects')->insert([
            'user_id' => $duplicate->id,
            'project_name' => 'Shared',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->service->merge($survivor->id, $duplicate->id, [], 0);

        $this->assertNotNull(User::withTrashed()->find($duplicate->id)->deleted_at);
    }

    public function test_repeat_merge_on_already_merged_duplicate_is_rejected(): void
    {
        $survivor = User::factory()->create();
        $duplicate = User::factory()->create();

        $outcomes = $this->service->mergeMany($survivor->id, [$duplicate->id], [], 0);
        $this->assertSame('merged', $outcomes[0]['status']);

        $outcomes2 = $this->service->mergeMany($survivor->id, [$duplicate->id], [], 0);
        $this->assertSame('skipped', $outcomes2[0]['status']);
    }

    public function test_command_dry_run_does_not_merge(): void
    {
        $survivor = User::factory()->create();
        $duplicate = User::factory()->create();

        $exit = Artisan::call('users:merge', [
            'survivor' => $survivor->id,
            'duplicates' => [$duplicate->id],
            '--dry-run' => true,
        ]);

        $this->assertSame(0, $exit);
        $this->assertNotNull($duplicate->fresh());
        $this->assertNull($duplicate->deleted_at);
    }

    public function test_merge_writes_audit_log_with_resolutions_and_counts(): void
    {
        $survivor = User::factory()->create(['name' => 'A', 'email' => 'a@x.com']);
        $duplicate = User::factory()->create(['name' => 'B', 'email' => 'b@x.com']);

        DB::table('transactions')->insert([
            'user_id' => $duplicate->id, 'amount' => 1.0, 'type' => 'received', 'currency_id' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->service->merge($survivor->id, $duplicate->id, ['name' => 'survivor'], 0);

        $log = AdminAuditLog::where('action', 'users.merged')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame($survivor->id, $log->meta['survivor_id']);
        $this->assertSame($duplicate->id, $log->meta['duplicate_id']);
        $this->assertSame(0, $log->meta['batch_snapshot']['tokens_revoked']);
        $this->assertNotEmpty($log->meta['batch_snapshot']['reassignments']);
    }

    public function test_merge_rejects_same_id(): void
    {
        $u = User::factory()->create();
        $this->expectException(\RuntimeException::class);
        $this->service->merge($u->id, $u->id, [], 0);
    }

    public function test_select_page_excludes_survivor_and_soft_deleted(): void
    {
        // a fixed name: a random one sometimes held "ali" and the admin turned up in the search
        $admin = User::factory()->create(['onboarding_completed' => true, 'name' => 'Owner', 'email' => 'owner@example.com']);
        $admin->assignRole('admin');
        $survivor = User::factory()->create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $match = User::factory()->create(['name' => 'Alicia', 'email' => 'alicia@example.com']);
        $deleted = User::factory()->create(['name' => 'Alick', 'email' => 'alick@example.com', 'deleted_at' => now()]);
        $other = User::factory()->create(['name' => 'Bob', 'email' => 'bob@example.com']);

        $response = $this->actingAs($admin)->get(
            route('admin.users.merge.select', $survivor->id, false).'?search=ali'
        );

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/MergeSelect')
            ->where('survivor.id', $survivor->id)
            ->where('search', 'ali')
            ->has('suggestions', 1)
            ->where('suggestions.0.id', $match->id)
        );
    }

    public function test_select_page_with_no_search_returns_empty_suggestions(): void
    {
        $admin = User::factory()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');
        $survivor = User::factory()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.users.merge.select', $survivor->id, false)
        );

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/MergeSelect')
            ->where('search', '')
            ->has('suggestions', 0)
        );
    }

    public function test_select_page_includes_recently_merged(): void
    {
        $admin = User::factory()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');
        $survivor = User::factory()->create();
        $merged = User::factory()->create([
            'name' => 'Old Dup',
            'email' => 'old@example.com',
            'deleted_at' => now(),
            'merged_into_user_id' => $survivor->id,
        ]);

        $response = $this->actingAs($admin)->get(
            route('admin.users.merge.select', $survivor->id, false)
        );

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('recently_merged.0.id', $merged->id)
            ->where('recently_merged.0.email', 'old@example.com')
        );
    }

    public function test_preview_route_loads_successfully_for_admin(): void
    {
        $admin = User::factory()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');
        $survivor = User::factory()->create();
        $duplicate = User::factory()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.users.merge.preview', $survivor->id).'?duplicate_ids[]='.$duplicate->id
        );

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/Merge')
            ->where('survivor.id', $survivor->id)
            ->has('duplicates', 1)
            ->where('duplicates.0.id', $duplicate->id)
        );
    }

    public function test_confirm_route_successfully_merges_users_and_redirects(): void
    {
        $admin = User::factory()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');
        $survivor = User::factory()->create();
        $duplicate = User::factory()->create();

        $txnId = DB::table('transactions')->insertGetId([
            'user_id' => $duplicate->id,
            'amount' => 50.0,
            'type' => 'received',
            'currency_id' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Notice we do NOT pass survivor_id in the request payload, matching the frontend behavior.
        $response = $this->actingAs($admin)->post(
            route('admin.users.merge.confirm', $survivor->id),
            [
                'duplicate_ids' => [$duplicate->id],
                'resolutions' => [],
            ]
        );

        $response->assertRedirect(route('admin.users.show', $survivor->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', ['id' => $txnId, 'user_id' => $survivor->id]);

        $trashed = User::withTrashed()->find($duplicate->id);
        $this->assertNotNull($trashed->deleted_at);
        $this->assertSame($survivor->id, $trashed->merged_into_user_id);
    }

    public function test_confirm_route_unauthorized_for_non_admins(): void
    {
        $client = User::factory()->create(['onboarding_completed' => true]);
        $client->assignRole('client');
        $survivor = User::factory()->create();
        $duplicate = User::factory()->create();

        $response = $this->actingAs($client)->post(
            route('admin.users.merge.confirm', $survivor->id),
            [
                'duplicate_ids' => [$duplicate->id],
                'resolutions' => [],
            ]
        );

        $response->assertForbidden();
    }

    public function test_merge_handles_roles_and_permissions_correctly(): void
    {
        $survivor = User::factory()->create();
        $duplicate = User::factory()->create();

        $roleId = DB::table('roles')->insertGetId([
            'name' => 'test-role',
            'guard_name' => 'web',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $permissionId = DB::table('permissions')->insertGetId([
            'name' => 'test-permission',
            'guard_name' => 'web',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('model_has_roles')->insert([
            'role_id' => $roleId,
            'model_type' => User::class,
            'model_id' => $duplicate->id,
        ]);

        DB::table('model_has_permissions')->insert([
            'permission_id' => $permissionId,
            'model_type' => User::class,
            'model_id' => $duplicate->id,
        ]);

        // Also assign survivor the same role to test conflict skipping
        DB::table('model_has_roles')->insert([
            'role_id' => $roleId,
            'model_type' => User::class,
            'model_id' => $survivor->id,
        ]);

        $this->service->merge($survivor->id, $duplicate->id, [], 0);

        $this->assertDatabaseHas('model_has_roles', [
            'role_id' => $roleId,
            'model_type' => User::class,
            'model_id' => $survivor->id,
        ]);

        $this->assertDatabaseHas('model_has_permissions', [
            'permission_id' => $permissionId,
            'model_type' => User::class,
            'model_id' => $survivor->id,
        ]);

        $this->assertDatabaseMissing('model_has_roles', [
            'model_type' => User::class,
            'model_id' => $duplicate->id,
        ]);

        $this->assertDatabaseMissing('model_has_permissions', [
            'model_type' => User::class,
            'model_id' => $duplicate->id,
        ]);
    }

    public function test_merge_keeps_oldest_id_when_initiated_from_newer_user(): void
    {
        $olderUser = User::factory()->create(['name' => 'Older Account', 'email' => 'older@example.com']);
        $newerUser = User::factory()->create(['name' => 'Newer Account', 'email' => 'newer@example.com']);

        $this->assertLessThan($newerUser->id, $olderUser->id);

        $txnId = DB::table('transactions')->insertGetId([
            'user_id' => $newerUser->id,
            'amount' => 120.0,
            'type' => 'received',
            'currency_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $preview = $this->service->preview($newerUser->id, $olderUser->id);
        $this->assertSame($olderUser->id, $preview['survivor']['id']);
        $this->assertSame($newerUser->id, $preview['duplicate']['id']);
        $this->assertSame(1, $preview['child_counts']['transactions.user_id'] ?? null);

        $this->service->merge($newerUser->id, $olderUser->id, [], 0);

        $this->assertNull($olderUser->fresh()->deleted_at);
        $trashedNewer = User::withTrashed()->find($newerUser->id);
        $this->assertNotNull($trashedNewer->deleted_at);
        $this->assertSame($olderUser->id, $trashedNewer->merged_into_user_id);

        $this->assertDatabaseHas('transactions', ['id' => $txnId, 'user_id' => $olderUser->id]);
        $this->assertDatabaseHas('user_emails', [
            'user_id' => $olderUser->id,
            'email' => 'newer@example.com',
        ]);
        $this->assertDatabaseHas('admin_audit_logs', [
            'action' => 'users.merged',
            'target_id' => $olderUser->id,
        ]);
    }

    public function test_preview_and_confirm_routes_elect_oldest_id_when_called_on_newer_user(): void
    {
        $admin = User::factory()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');

        $olderUser = User::factory()->create(['name' => 'Original Client', 'email' => 'original@example.com']);
        $newerUser = User::factory()->create(['name' => 'Recent Duplicate', 'email' => 'recent@example.com']);

        $previewResponse = $this->actingAs($admin)->get(
            route('admin.users.merge.preview', $newerUser->id).'?duplicate_ids[]='.$olderUser->id
        );

        $previewResponse->assertOk();
        $previewResponse->assertInertia(fn ($page) => $page
            ->component('Admin/Users/Merge')
            ->where('survivor.id', $olderUser->id)
            ->where('auto_swapped_from_id', $newerUser->id)
            ->has('duplicates', 1)
            ->where('duplicates.0.id', $newerUser->id)
        );

        $confirmResponse = $this->actingAs($admin)->post(
            route('admin.users.merge.confirm', $newerUser->id),
            [
                'duplicate_ids' => [$olderUser->id],
                'resolutions' => [],
            ]
        );

        $confirmResponse->assertRedirect(route('admin.users.show', $olderUser->id));
        $this->assertNull($olderUser->fresh()->deleted_at);
        $this->assertSame($olderUser->id, User::withTrashed()->find($newerUser->id)->merged_into_user_id);
    }

    public function test_command_keeps_oldest_id_when_newer_passed_as_survivor(): void
    {
        $olderUser = User::factory()->create(['email' => 'cli-old@example.com']);
        $newerUser = User::factory()->create(['email' => 'cli-new@example.com']);

        $exit = Artisan::call('users:merge', [
            'survivor' => $newerUser->id,
            'duplicates' => [$olderUser->id],
            '--yes' => true,
        ]);

        $this->assertSame(0, $exit);
        $this->assertNull($olderUser->fresh()->deleted_at);
        $this->assertSame($olderUser->id, User::withTrashed()->find($newerUser->id)->merged_into_user_id);
    }
}
