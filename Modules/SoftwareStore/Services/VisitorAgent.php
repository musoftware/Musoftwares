<?php

namespace Modules\SoftwareStore\Services;

/** Tells a person's browser from a search engine bot or a link preview, so public view counters count people. */
final class VisitorAgent
{
    public static function isBot(?string $userAgent): bool
    {
        return $userAgent === null || preg_match('~bot|crawl|spider|slurp|facebookexternalhit|preview|headless~i', $userAgent) === 1;
    }
}
