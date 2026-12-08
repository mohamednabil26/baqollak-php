<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Models\Block;
use App\Models\Follow;
use App\Models\Mute;
use App\Models\User;
use App\Repositories\RelationRepository;
use App\Repositories\UserRepository;

final class RelationService
{
    private RelationRepository $follows;
    private RelationRepository $blocks;
    private RelationRepository $mutes;

    public function __construct(
        private readonly UserRepository $users = new UserRepository(),
        private readonly NotificationService $notifications = new NotificationService(),
    ) {
        $this->follows = new RelationRepository(Follow::class);
        $this->blocks = new RelationRepository(Block::class);
        $this->mutes = new RelationRepository(Mute::class);
    }

    public function follow(User $me, int $targetId): void
    {
        $this->ensureOther($me, $targetId);
        if ($this->blocks->exists($me->getId(), $targetId) || $this->blocks->exists($targetId, $me->getId())) {
            throw HttpException::forbidden('You can’t follow this account.');
        }
        if ($this->follows->add($me->getId(), $targetId)) {
            $this->notifications->notify($targetId, $me->getId(), Follow::notificationType());
        }
    }

    public function unfollow(User $me, int $targetId): void
    {
        $this->follows->remove($me->getId(), $targetId);
    }

    public function removeFollower(User $me, int $followerId): void
    {
        $this->follows->remove($followerId, $me->getId());
    }

    public function block(User $me, int $targetId): void
    {
        $this->ensureOther($me, $targetId);
        $this->blocks->add($me->getId(), $targetId);
        $this->follows->remove($me->getId(), $targetId);
        $this->follows->remove($targetId, $me->getId());
    }

    public function unblock(User $me, int $targetId): void
    {
        $this->blocks->remove($me->getId(), $targetId);
    }

    public function mute(User $me, int $targetId): void
    {
        $this->ensureOther($me, $targetId);
        $this->mutes->add($me->getId(), $targetId);
    }

    public function unmute(User $me, int $targetId): void
    {
        $this->mutes->remove($me->getId(), $targetId);
    }

    private function ensureOther(User $me, int $targetId): void
    {
        if ($me->getId() === $targetId) {
            throw HttpException::badRequest('You can’t do that to yourself.');
        }
        if ($this->users->find($targetId) === null) {
            throw HttpException::notFound('This account doesn’t exist.');
        }
    }
}
