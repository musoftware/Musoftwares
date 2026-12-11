<?php

namespace Modules\AppBuilder\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\AppBuilder\Services\QuotePricer;
use Tests\TestCase;

/** The public estimator's price is the quote: the lowest price of a kind of project only applies without one. */
class QuotePricerEstimatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_estimators_price_is_the_quote_even_below_the_lowest_price_of_the_kind(): void
    {
        $pricer = app(QuotePricer::class);

        $this->assertSame(80.0, (float) config('builder.project_types.desktop'));
        $this->assertSame(30.0, (float) $pricer->price(45000, false, 0, 'desktop', 30.0)['amount']);
        // the work itself can still cost more than the estimator says
        $this->assertGreaterThan(30.0, (float) $pricer->price(200000, true, 0, 'desktop', 30.0)['amount']);
    }

    public function test_without_an_estimator_price_the_lowest_price_of_the_kind_still_applies(): void
    {
        $this->assertSame(80.0, (float) app(QuotePricer::class)->price(45000, false, 0, 'desktop', 0.0)['amount']);
    }
}
