<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Poll;
use App\Models\PollOption;

final class PollRepository extends BaseRepository
{
    public function create(int $postId, array $options, int $hours): void
    {
        $this->run('INSERT INTO polls (post_id, ends_at) VALUES (?, UTC_TIMESTAMP() + INTERVAL ? HOUR)', [$postId, $hours]);
        $pollId = $this->lastId();
        foreach (array_values($options) as $position => $text) {
            $this->run('INSERT INTO poll_options (poll_id, text, position) VALUES (?, ?, ?)', [$pollId, $text, $position]);
        }
    }

    public function forPosts(array $postIds): array
    {
        if (!$postIds) return [];
        $polls = [];
        $byId = [];
        foreach ($this->rows('SELECT * FROM polls WHERE post_id IN (' . self::placeholders($postIds) . ')', array_values($postIds)) as $row) {
            $poll = Poll::fromRow($row);
            $polls[$poll->getPostId()] = $poll;
            $byId[$poll->getId()] = $poll;
        }
        if (!$byId) return [];
        $ids = array_keys($byId);
        foreach ($this->rows('SELECT * FROM poll_options WHERE poll_id IN (' . self::placeholders($ids) . ') ORDER BY position', $ids) as $row) {
            $option = PollOption::fromRow($row);
            $byId[$option->getPollId()]->addOption($option);
        }
        foreach ($this->rows('SELECT * FROM poll_votes WHERE poll_id IN (' . self::placeholders($ids) . ')', $ids) as $row) {
            $byId[(int) $row['poll_id']]->addVote((int) $row['user_id'], (int) $row['option_id']);
        }
        return $polls;
    }

    public function findByPost(int $postId): ?Poll
    {
        return $this->forPosts([$postId])[$postId] ?? null;
    }

    public function hasVoted(int $userId, Poll $poll): bool
    {
        return (bool) $this->value('SELECT 1 FROM poll_votes WHERE user_id = ? AND poll_id = ?', [$userId, $poll->getId()]);
    }

    public function vote(int $userId, Poll $poll, PollOption $option): void
    {
        $this->run(
            'INSERT INTO poll_votes (user_id, poll_id, option_id, created_at) VALUES (?, ?, ?, UTC_TIMESTAMP())',
            [$userId, $poll->getId(), $option->getId()]
        );
    }
}
