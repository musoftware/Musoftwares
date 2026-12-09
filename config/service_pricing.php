<?php

/*
 * A timed task is sold as a service. The AI evaluation that prices it is told these facts.
 */
return [
    // Minutes every task costs besides the timer: reading the request, connecting by AnyDesk
    // and checking the result before telling the client.
    'setup_minutes' => [
        'read_request' => 5,
        'connect_anydesk' => 5,
        'check_and_report' => 5,
    ],
];
