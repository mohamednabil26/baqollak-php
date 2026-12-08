<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Models\Block;
use App\Models\Follow;
use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use App\Repositories\RelationRepository;

final class PrivacyService
{
    public function __construct(
        private readonly RelationRepository $follows = new RelationRepository(Follow::class),
        private readonly RelationRepository $blocks = new RelationRepository(Block::class),
        private readonly PostRepository $posts = new PostRepository(),
    ) {
    }

    public function isFollowing(int $userId, int $targetId): bool
    {
        return $this->follows->exists($userId, $targetId);
    }

    public function hasBlocked(int $userId, int $targetId): bool
    {
        return $this->blocks->exists($userId, $targetId);
    }

    public function blockedEitherWay(int $a, int $b): bool
    {
        return $this->hasBlocked($a, $b) || $this->hasBlocked($b, $a);
    }

    public function whyHidden(Post $post, ?User $viewer): ?string
    {
        $author = $post->getAuthorId();
        if ($viewer !== null && $this->hasBlocked($viewer->getId(), $author)) {
            return 'You blocked the author of this post.';
        }
        if ($viewer !== null && $this->hasBlocked($author, $viewer->getId())) {
            return 'The author of this post blocked you.';
        }
        if ($post->isFollowersOnly() && !$post->isWrittenBy($viewer)
            && ($viewer === null || !$this->isFollowing($viewer->getId(), $author))) {
            return 'This post is for followers only.';
        }
        return null;
    }

    public function visiblePost(int $postId, ?User $viewer): Post
    {
        $post = $this->posts->find($postId) ?? throw HttpException::notFound('This post was deleted or doesn’t exist.');
        $reason = $this->whyHidden($post, $viewer);
        if ($reason !== null) {
            throw HttpException::forbidden($reason);
        }
        return $post;
    }
}
