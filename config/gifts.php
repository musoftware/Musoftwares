<?php

// The weekly discount every client gets by opening the app. Nothing here needs work from the admin.
return [
    'percent' => 5,
    // the most one coupon takes off, and the smallest top-up that earns the extra money; both in EGP
    'max_discount_egp' => 500,
    'min_top_up_egp' => 500,
    'valid_days' => 7,
];
