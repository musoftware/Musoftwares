<?php

namespace App\Support;

/** What a community post may not carry: links, emails and phone numbers, which is how spam and poaching arrive. */
class CommunityText
{
    private const LINK = '~(https?://|www\.|\b[\p{L}\p{N}-]+\.(com|net|org|io|app|me|co|eg|sa|ae|shop|store|info|online|site|xyz|link|ly)\b)~iu';

    private const EMAIL = '~\S+@\S+\.\S+~u';

    private const PHONE = '~\d{9,}~';

    /** The translation key of the problem, or null when the text is fine. */
    public static function problem(string $text): ?string
    {
        if (preg_match(self::EMAIL, $text) || preg_match(self::LINK, $text)) {
            return 'community.no_links';
        }

        return preg_match(self::PHONE, self::digitsJoined($text)) ? 'community.no_phones' : null;
    }

    /** Arabic digits read as Latin ones, and a number split by spaces or dashes read as one. */
    private static function digitsJoined(string $text): string
    {
        $latin = strtr($text, array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩'), str_split('0123456789')));

        return (string) preg_replace('~(?<=\d)[\s().+_-]+(?=\d)~u', '', $latin);
    }
}
