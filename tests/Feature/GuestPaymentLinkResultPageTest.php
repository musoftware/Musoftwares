<?php

namespace Tests\Feature;

use App\Models\PaymentLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** After paying a payment link, the gateway sends the customer back to /pay/success or /pay/failure. */
class GuestPaymentLinkResultPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_success_page_opens_and_is_not_read_as_a_link_id(): void
    {
        $link = PaymentLink::factory()->create(['user_id' => User::factory()->create()->id, 'amount' => 100]);

        $this->get(route('guest.payment-links.success', ['link' => $link->uuid]))
            ->assertOk()
            ->assertSee(__('general.payment_successful_thank_you'));
    }

    public function test_the_failure_page_opens(): void
    {
        $this->get(route('guest.payment-links.failure'))
            ->assertOk()
            ->assertSee(__('general.payment_failed_please_try_again'));
    }

    public function test_a_payment_link_still_opens_by_its_id(): void
    {
        $link = PaymentLink::factory()->create(['user_id' => User::factory()->create()->id, 'amount' => 100]);

        $this->get(route('guest.payment-links.show', $link->uuid))->assertOk();
    }
}
