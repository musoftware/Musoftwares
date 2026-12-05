<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CommunityPost;
use App\Services\Community;
use App\Support\CommunityShareLink;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The public page of one shared community post: its text, the writer's first name and marks, and the reply count.
 * Nothing else of the community is public. Hidden, deleted or unknown posts are a 404.
 */
class CommunityShareController extends Controller
{
    private const DESCRIPTION_LENGTH = 160;

    public function show(int $post, string $token, Community $community): View
    {
        $item = CommunityPost::with('author.loyaltyTier')->whereNull('hidden_at')->find($post);
        abort_if($item === null || $item->author === null || ! CommunityShareLink::matches($item, $token), 404);
        $author = $community->author($item->author);

        return view('community.share', [
            'post' => $item,
            'author' => $author,
            'shareUrl' => CommunityShareLink::for($item),
            'title' => __('community.share_title', ['name' => $author['name']]),
            'description' => Str::limit(Str::squish($item->body), self::DESCRIPTION_LENGTH),
        ]);
    }
}
