<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\CommunityPost;

/**
 * The public link of one community post. The code is made from the post id and the app key, so nobody can walk
 * through the posts by changing the number: only a post someone shared can be opened.
 */
final class CommunityShareLink
{
    private const CODE_LENGTH = 16;

    public static function for(CommunityPost $post): string
    {
        return route('community.share', ['post' => $post->id, 'token' => self::code($post->id)]);
    }

    public static function matches(CommunityPost $post, string $token): bool
    {
        return hash_equals(self::code($post->id), $token);
    }

    private static function code(int $postId): string
    {
        return substr(hash_hmac('sha256', "community-post:{$postId}", (string) config('app.key')), 0, self::CODE_LENGTH);
    }
}
