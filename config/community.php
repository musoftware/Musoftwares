<?php

/** The app community's AI member. The model it uses is services.anthropic.community_model. */
return [
    'ai' => [
        'enabled' => (bool) env('COMMUNITY_AI_ENABLED', true),
        // shown as the bot's name; it always carries the AI badge, so nobody takes it for a person
        'name' => env('COMMUNITY_AI_NAME', 'مساعد Musoftwares'),
        'max_tokens' => (int) env('COMMUNITY_AI_MAX_TOKENS', 200),
        'replies_per_day' => (int) env('COMMUNITY_AI_REPLIES_PER_DAY', 200),
        // replies to one member's posts in a day
        'replies_per_member' => (int) env('COMMUNITY_AI_REPLIES_PER_MEMBER', 3),
        // a short random wait, so the reply does not land the same second
        'delay_min_seconds' => (int) env('COMMUNITY_AI_DELAY_MIN', 60),
        'delay_max_seconds' => (int) env('COMMUNITY_AI_DELAY_MAX', 180),
    ],
];
