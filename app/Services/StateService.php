<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\Block;
use App\Models\Bookmark;
use App\Models\Follow;
use App\Models\Mute;
use App\Models\Notification;
use App\Models\Post;
use App\Models\PostLike;
use App\Models\Repost;
use App\Models\User;
use App\Repositories\InteractionRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\PollRepository;
use App\Repositories\PostRepository;
use App\Repositories\RelationRepository;
use App\Repositories\UserRepository;

final class StateService
{
    public function __construct(
        private readonly UserRepository $users = new UserRepository(),
        private readonly PostRepository $posts = new PostRepository(),
        private readonly PollRepository $polls = new PollRepository(),
        private readonly NotificationRepository $notifications = new NotificationRepository(),
    ) {
    }

    public function snapshot(?User $viewer): array
    {
        $viewerId = $viewer?->getId() ?? 0;

        $following = [];
        foreach ((new RelationRepository(Follow::class))->all() as $follow) {
            $following[$follow->getUserId()][] = (string) $follow->getTargetId();
        }
        $blocks = [];
        if ($viewerId) {
            foreach ((new RelationRepository(Block::class))->involving($viewerId) as $block) {
                $blocks[$block->getUserId()][] = (string) $block->getTargetId();
            }
        }

        $users = array_map(function (User $user) use ($following, $blocks) {
            return $user->toArray() + [
                'following' => $following[$user->getId()] ?? [],
                'blocks' => $blocks[$user->getId()] ?? [],
            ];
        }, $this->users->all());

        $posts = $this->posts->visibleTo($viewerId);
        $ids = array_map(fn (Post $p) => $p->getId(), $posts);
        $likes = [];
        foreach ((new InteractionRepository(PostLike::class))->forPosts($ids) as $like) {
            $likes[$like->getPostId()][] = $like->getUserId();
        }
        $reposts = [];
        foreach ((new InteractionRepository(Repost::class))->forPosts($ids) as $repost) {
            $reposts[$repost->getPostId()][(string) $repost->getUserId()] = $repost->getCreatedAt();
        }
        $polls = $this->polls->forPosts($ids);
        $postsOut = array_map(
            fn (Post $p) => $p->withInteractions($likes[$p->getId()] ?? [], $reposts[$p->getId()] ?? [], $polls[$p->getId()] ?? null)->toArray(),
            $posts
        );

        return [
            'csrf' => Session::csrfToken(),
            'me' => $viewer ? (string) $viewerId : null,
            'email' => $viewer?->getEmail(),
            'users' => $users,
            'posts' => $postsOut,
            'notifications' => $viewer
                ? array_map(fn (Notification $n) => $n->toArray(), $this->notifications->forRecipient($viewerId))
                : [],
            'priv' => [
                'mutes' => $viewer ? (new RelationRepository(Mute::class))->targetsOf($viewerId) : [],
                'bookmarks' => $viewer ? array_map('strval', (new InteractionRepository(Bookmark::class))->postIdsOf($viewerId)) : [],
            ],
        ];
    }
}
