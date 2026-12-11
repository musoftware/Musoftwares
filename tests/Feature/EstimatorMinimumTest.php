<?php

namespace Tests\Feature;

use Tests\TestCase;

/** The estimator's lowest price per platform is the AI chat's lowest quote for that kind of project. */
class EstimatorMinimumTest extends TestCase
{
    public function test_the_estimators_minimums_equal_the_chats_project_type_minimums(): void
    {
        preg_match('/PLATFORM_MINIMUM_USD = \{([^}]*)\}/', file_get_contents(resource_path('js/Components/Estimator/ProjectEstimator.jsx')), $found);
        preg_match_all('/(\w+):\s*(\d+)/', $found[1] ?? '', $pairs, PREG_SET_ORDER);
        $estimator = collect($pairs)->mapWithKeys(fn (array $pair) => [$pair[1] => (int) $pair[2]])->all();

        $types = config('builder.project_types');
        $smallest = fn (string $platform) => collect(config('builder.estimator.platforms'))->filter(fn ($p) => $p === $platform)->keys()->map(fn (string $type) => $types[$type])->min();

        $this->assertEquals($smallest('web'), $estimator['web']);
        $this->assertEquals($smallest('mobile'), $estimator['mobile']);
        $this->assertEquals($smallest('desktop'), $estimator['desktop']);
        // a landing page is the chat's one-page kind
        $this->assertEquals($types['page'], $estimator['landing']);
    }
}
