<?php

namespace Tests\Feature\Admin;

use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use App\Models\SerialUserDevice;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SerialDeviceControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $clientUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->admin = User::factory()->create(['onboarding_completed' => true]);
        $this->admin->assignRole('admin');

        $this->clientUser = User::factory()->create(['onboarding_completed' => true]);
        $this->clientUser->assignRole('client');
    }

    public function test_admin_can_view_serial_devices_index()
    {
        $response = $this->actingAs($this->admin)->get('/admin/serial-devices');
        $response->assertStatus(200);
    }

    public function test_devices_per_software_are_split_by_state()
    {
        $software = SerialSoftware::create(['name' => 'Four-Fetcher']);
        $device = fn (string $id, string $status) => SerialDevice::factory()->create(['device_id' => $id, 'status' => $status, 'serial_software_id' => $software->id]);
        $device('A1', 'active');
        $device('A2', 'active');
        $device('E1', 'active');
        $device('I1', 'inactive');
        $device('B1', 'blocked');
        SerialUserDevice::create(['device_id' => 'A2', 'status' => 'active', 'expires_at' => now()->addDay()]);
        SerialUserDevice::create(['device_id' => 'E1', 'status' => 'active', 'expires_at' => now()->subDay()]);

        $this->actingAs($this->admin)->get('/admin/serial-devices')
            ->assertInertia(fn ($page) => $page
                ->where('stats.devices_per_software.0.name', 'Four-Fetcher')
                ->where('stats.devices_per_software.0.devices_count', 5)
                ->where('stats.devices_per_software.0.active', 2)
                ->where('stats.devices_per_software.0.expired', 1)
                ->where('stats.devices_per_software.0.inactive', 1)
                ->where('stats.devices_per_software.0.blocked', 1));
    }

    public function test_non_admin_cannot_view_serial_devices_index()
    {
        $response = $this->actingAs($this->clientUser)->get('/admin/serial-devices');
        $response->assertStatus(403);
    }

    public function test_admin_can_update_serial_device_status()
    {
        $device = SerialDevice::factory()->create([
            'device_id' => 'DEV123',
            'status' => 'active',
            'machine_name' => 'Machine 1',
        ]);

        $response = $this->actingAs($this->admin)->patch("/admin/serial-devices/{$device->id}/status", [
            'status' => 'inactive',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('serial_devices', [
            'id' => $device->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_delete_serial_device()
    {
        $device = SerialDevice::factory()->create([
            'device_id' => 'DEV123',
            'status' => 'active',
            'machine_name' => 'Machine 1',
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/serial-devices/{$device->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('serial_devices', [
            'id' => $device->id,
        ]);
    }

    public function test_admin_can_export_serial_devices()
    {
        $response = $this->actingAs($this->admin)->get('/admin/serial-devices/export');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_bulk_update_status()
    {
        $device1 = SerialDevice::factory()->create(['device_id' => 'DEV1', 'status' => 'active', 'machine_name' => 'Machine 1']);
        $device2 = SerialDevice::factory()->create(['device_id' => 'DEV2', 'status' => 'active', 'machine_name' => 'Machine 2']);

        $response = $this->actingAs($this->admin)->post('/admin/serial-devices/bulk-status', [
            'ids' => [$device1->id, $device2->id],
            'status' => 'inactive',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('serial_devices', ['id' => $device1->id, 'status' => 'inactive']);
        $this->assertDatabaseHas('serial_devices', ['id' => $device2->id, 'status' => 'inactive']);
    }

    public function test_admin_can_bulk_delete()
    {
        $device1 = SerialDevice::factory()->create(['device_id' => 'DEV1', 'status' => 'active', 'machine_name' => 'Machine 1']);
        $device2 = SerialDevice::factory()->create(['device_id' => 'DEV2', 'status' => 'active', 'machine_name' => 'Machine 2']);

        $response = $this->actingAs($this->admin)->post('/admin/serial-devices/bulk-delete', [
            'ids' => [$device1->id, $device2->id],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('serial_devices', ['id' => $device1->id]);
        $this->assertSoftDeleted('serial_devices', ['id' => $device2->id]);
    }

    public function test_admin_can_view_serial_device_show()
    {
        $device = SerialDevice::factory()->create([
            'device_id' => 'DEV_SHOW_123',
            'status' => 'active',
            'machine_name' => 'Test Machine',
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/serial-devices/{$device->id}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/SerialDevices/Show')
            ->has('device')
            ->has('customKeys')
            ->has('statuses')
        );
    }

    public function test_non_admin_cannot_view_serial_device_show()
    {
        $device = SerialDevice::factory()->create([
            'device_id' => 'DEV_SHOW_456',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->clientUser)->get("/admin/serial-devices/{$device->id}");
        $response->assertStatus(403);
    }

    public function test_admin_can_update_device_expiration()
    {
        $device = SerialDevice::factory()->create([
            'device_id' => 'DEV_EXP_789',
            'status' => 'active',
        ]);

        $userDevice = \App\Models\SerialUserDevice::create([
            'user_id' => $this->clientUser->id,
            'device_id' => $device->device_id,
            'status' => 'active',
            'expires_at' => now()->addDays(10),
        ]);

        $response = $this->actingAs($this->admin)->patch("/admin/serial-devices/{$device->id}/expires-at", [
            'is_lifetime' => true,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertNull($userDevice->fresh()->expires_at);
    }

    public function test_admin_can_view_quick_activate(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.serial-devices.quick-activate'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/SerialDevices/QuickActivate')
            ->has('softwares')
            ->has('recentActivations')
            ->has('users')
        );
    }

    public function test_admin_can_lookup_device(): void
    {
        $software = \App\Models\SerialSoftware::factory()->create();
        $device = SerialDevice::factory()->create([
            'serial_software_id' => $software->id,
            'device_id' => 'DEV_LOOKUP_123',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.serial-devices.lookup', [
            'device_id' => 'DEV_LOOKUP_123',
        ]));

        $response->assertStatus(200);
        $response->assertJson([
            'found' => true,
            'clean_device_id' => 'DEV_LOOKUP_123',
        ]);
    }

    public function test_admin_can_execute_quick_activation(): void
    {
        $software = \App\Models\SerialSoftware::factory()->create([
            'billing_cycle' => 'monthly',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.serial-devices.execute-quick-activate'), [
            'device_id' => 'NEW-DEV-999',
            'software_id' => $software->id,
            'duration_type' => 'software_default',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('serial_devices', [
            'serial_software_id' => $software->id,
            'device_id' => 'NEW-DEV-999',
            'status' => 'active',
        ]);
    }
}

