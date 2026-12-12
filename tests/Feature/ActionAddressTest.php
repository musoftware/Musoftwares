<?php

namespace Tests\Feature;

use Tests\TestCase;

class ActionAddressTest extends TestCase
{
    public function test_an_action_address_opened_in_the_browser_goes_back_to_its_page_instead_of_405(): void
    {
        $this->get('/logout')->assertRedirect();
        $this->get('/logout', ['referer' => url('/login')])->assertRedirect(url('/login'));
    }
}
