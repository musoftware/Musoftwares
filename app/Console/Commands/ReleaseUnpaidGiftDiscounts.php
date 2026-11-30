<?php

namespace App\Console\Commands;

use App\Services\GiftCoupons;
use Illuminate\Console\Command;

class ReleaseUnpaidGiftDiscounts extends Command
{
    protected $signature = 'gifts:release';

    protected $description = 'Take back app coupon discounts from invoices that were not paid before the coupon ended';

    public function handle(GiftCoupons $gifts): int
    {
        $this->info('Released '.$gifts->releaseUnpaid());

        return self::SUCCESS;
    }
}
