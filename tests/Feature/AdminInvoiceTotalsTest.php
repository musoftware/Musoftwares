<?php

namespace Tests\Feature;

use App\Models\AdminSettings;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminInvoiceTotalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_listed_invoice_carries_its_unpaid_amount_in_the_business_currency(): void
    {
        foreach ([[1, 'USD'], [2, 'EGP']] as [$id, $code]) {
            Currency::firstOrCreate(['id' => $id], ['currency' => $code, 'symbol' => $code, 'string_format' => $code.' %01.2f']);
        }
        AdminSettings::SetValue('business_currency', '2');
        AdminSettings::SetValue('exchange_update_date', now()->toDateString());
        foreach ([[1, 2, 50], [2, 1, 0.02]] as [$from, $to, $rate]) {
            CurrenciesExchange::create(['currency1' => $from, 'currency2' => $to, 'rate' => $rate, 'date_string' => now()->toDateString()]);
        }
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create(['currency_id' => 2, 'email_verified_at' => now(), 'onboarding_completed' => true]);
        $admin->assignRole('admin');
        $client = User::factory()->create(['currency_id' => 1]);
        $invoice = Invoice::create(['user_id' => $client->id, 'currency_id' => 1, 'status' => 'unpaid']);
        InvoiceItem::create(['invoice_id' => $invoice->id, 'item_title' => 'Work', 'qty' => 1, 'amount' => 180]);
        $invoice->refresh()->save();

        $this->actingAs($admin)->get(route('admin.invoices.unpaid'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('invoices.data.0.unpaid_amount', 180)
                ->where('invoices.data.0.business_unpaid_amount', 9000));
    }
}
