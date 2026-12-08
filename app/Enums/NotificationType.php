<?php

declare(strict_types=1);

namespace App\Enums;

enum NotificationType: string
{
    case Like = 'like';
    case Repost = 'repost';
    case Reply = 'reply';
    case Quote = 'quote';
    case Follow = 'follow';
    case Mention = 'mention';

    public function message(): string
    {
        return match ($this) {
            self::Like => 'liked your post',
            self::Repost => 'reposted your post',
            self::Reply => 'replied to you',
            self::Quote => 'quoted your post',
            self::Follow => 'followed you',
            self::Mention => 'mentioned you',
        };
    }

    public function linksToPost(): bool
    {
        return $this !== self::Follow;
    }
}
