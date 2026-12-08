<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Models\Bookmark;
use App\Models\PostLike;
use App\Models\Repost;
use App\Models\User;
use App\Repositories\InteractionRepository;
use App\Repositories\PollRepository;

final class InteractionService
{
    public function __construct(
        private readonly PrivacyService $privacy = new PrivacyService(),
        private readonly NotificationService $notifications = new NotificationService(),
        private readonly PollRepository $polls = new PollRepository(),
    ) {
    }

    public function toggleLike(User $user, int $postId): bool
    {
        return $this->toggle(PostLike::class, $user, $postId);
    }

    public function toggleRepost(User $user, int $postId): bool
    {
        return $this->toggle(Repost::class, $user, $postId);
    }

    public function toggleBookmark(User $user, int $postId): bool
    {
        return $this->toggle(Bookmark::class, $user, $postId);
    }

    public function vote(User $user, int $postId, int $optionIndex): void
    {
        $this->privacy->visiblePost($postId, $user);
        $poll = $this->polls->findByPost($postId) ?? throw HttpException::notFound('This post has no poll.');
        if (!$poll->isOpen()) {
            throw HttpException::badRequest('This poll has ended.');
        }
        if ($this->polls->hasVoted($user->getId(), $poll)) {
            throw HttpException::badRequest('You already voted.');
        }
        $option = $poll->optionAt($optionIndex) ?? throw HttpException::badRequest('That choice doesn’t exist.');
        $this->polls->vote($user->getId(), $poll, $option);
    }

    private function toggle(string $model, User $user, int $postId): bool
    {
        $post = $this->privacy->visiblePost($postId, $user);
        if ($model === Repost::class && $post->isFollowersOnly()) {
            throw HttpException::badRequest('Followers-only posts can’t be reposted.');
        }
        $repository = new InteractionRepository($model);
        if ($repository->exists($user->getId(), $postId)) {
            $repository->remove($user->getId(), $postId);
            return false;
        }
        $repository->add($user->getId(), $postId);
        $this->notifications->notify($post->getAuthorId(), $user->getId(), $model::notificationType(), $postId);
        return true;
    }
}
