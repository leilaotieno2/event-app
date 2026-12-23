<?php

use PHPUnit\Framework\TestCase;

final class RecommendationsTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $this->pdo->exec(file_get_contents(__DIR__ . '/../sql/schema_sqlite.sql'));
        $this->pdo->exec("INSERT INTO users (id, name, email, password_hash) VALUES (1, 'Ann', 'ann@test', 'x')");
        $future = date('Y-m-d H:i:s', strtotime('+10 days'));
        $past = date('Y-m-d H:i:s', strtotime('-10 days'));
        $events = [
            [1, 'Go Workshop', 'Technology', $future],
            [2, 'Kubernetes Night', 'Technology', $future],
            [3, 'Charity Run', 'Sports', $future],
            [4, 'Old Tech Talk', 'Technology', $past],
        ];
        $stmt = $this->pdo->prepare('INSERT INTO events (id, title, category, event_date, total_slots) VALUES (?, ?, ?, ?, 50)');
        foreach ($events as $e) {
            $stmt->execute($e);
        }
    }

    public function testNewUsersGetUpcomingEvents(): void
    {
        $ids = array_column(ai_recommend_events($this->pdo, 1, 10), 'id');
        $this->assertEqualsCanonicalizing([1, 2, 3], array_map('intval', $ids));
    }

    public function testRecommendsUpcomingEventsInCategoriesTheUserLikesAndSkipsOnesTheyJoined(): void
    {
        $this->pdo->exec("INSERT INTO registrations (user_id, event_id, checkin_code) VALUES (1, 1, 'ABC123')");
        $ids = array_map('intval', array_column(ai_recommend_events($this->pdo, 1, 10), 'id'));
        $this->assertSame([2], $ids); // same category, upcoming, not already joined; past and Sports excluded
    }
}
