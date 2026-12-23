<?php

use PHPUnit\Framework\TestCase;

final class SecurityHelpersTest extends TestCase
{
    public function testEscapeNeutralisesHtml(): void
    {
        $this->assertSame('&lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;', e("<script>alert('x')</script>"));
        $this->assertSame('', e(null));
    }

    public function testCleanInputStripsTagsAndWhitespace(): void
    {
        $this->assertSame('hello', clean_input("  <b>hello</b>  "));
    }

    public function testCsrfTokenIsStablePerSessionAndUnguessable(): void
    {
        $first = csrf_token();
        $this->assertSame($first, csrf_token());
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $first);
        $this->assertStringContainsString($first, csrf_field());
    }
}
