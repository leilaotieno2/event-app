<?php

use PHPUnit\Framework\TestCase;

final class AiStubTest extends TestCase
{
    private array $event = [
        'title' => 'Nairobi Cloud Meetup',
        'description' => 'An evening of talks on running workloads on AWS.',
        'location' => 'iHub, Nairobi',
        'event_date' => '2027-03-14 18:00:00',
        'slots_remaining' => 3,
        'total_slots' => 40,
        'category' => 'Technology',
    ];

    public function testStubModeIsUsedWithoutAKey(): void
    {
        $this->assertFalse(ai_is_live());
        ai_answer_question($this->event, 'Where is it?');
        $this->assertSame('stub', ai_last_source());
    }

    public function testAnswersLocationDateAndAvailability(): void
    {
        $this->assertStringContainsString('iHub, Nairobi', ai_answer_question($this->event, 'Where is the venue?'));
        $this->assertStringContainsString('14 Mar 2027', ai_answer_question($this->event, 'What time does it start?'));
        $this->assertStringContainsString('3 slot(s) remaining', ai_answer_question($this->event, 'Are there spaces left?'));
    }

    public function testFullEventPointsToTheWaitlist(): void
    {
        $full = ['slots_remaining' => 0] + $this->event;
        $this->assertStringContainsString('waitlist', ai_answer_question($full, 'Is it full?'));
    }

    public function testDescriptionUsesTheCategoryOpenerAndFacts(): void
    {
        $text = ai_generate_description('Cloud Meetup', 'Technology', 'iHub', '14 Mar 2027', 'Pizza provided');
        $this->assertStringStartsWith('Join us for Cloud Meetup', $text);
        $this->assertStringContainsString('iHub', $text);
        $this->assertStringContainsString('Pizza provided.', $text);
    }

    public function testUnknownCategoryUsesTheGeneralOpener(): void
    {
        $this->assertStringStartsWith("Don't miss X", ai_generate_description('X', 'Unknown', '', 'soon'));
    }
}
