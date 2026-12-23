<?php

use PHPUnit\Framework\TestCase;

final class AiResponseParsingTest extends TestCase
{
    public function testJoinsAllTextBlocksAndSkipsThinking(): void
    {
        $data = [
            'stop_reason' => 'end_turn',
            'content' => [
                ['type' => 'thinking', 'thinking' => ''],
                ['type' => 'text', 'text' => 'Doors open at 9 AM. '],
                ['type' => 'text', 'text' => 'Bring your ID.'],
            ],
        ];
        $this->assertSame('Doors open at 9 AM. Bring your ID.', ai_parse_anthropic_response($data));
    }

    public function testRefusalFallsBackToStub(): void
    {
        $data = ['stop_reason' => 'refusal', 'content' => []];
        $this->assertNull(ai_parse_anthropic_response($data));
    }

    public function testEmptyOrMissingTextFallsBackToStub(): void
    {
        $this->assertNull(ai_parse_anthropic_response(null));
        $this->assertNull(ai_parse_anthropic_response(['content' => [['type' => 'thinking', 'thinking' => '']]]));
        $this->assertNull(ai_parse_anthropic_response(['content' => [['type' => 'text', 'text' => '   ']]]));
    }
}
