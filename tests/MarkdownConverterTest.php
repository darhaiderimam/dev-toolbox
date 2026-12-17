<?php

declare(strict_types=1);

namespace Tests;

use App\Tools\MarkdownConverter;
use PHPUnit\Framework\TestCase;

final class MarkdownConverterTest extends TestCase
{
    public function testConvertsHeadingsListsAndEmphasis(): void
    {
        $html = (new MarkdownConverter())->toHtml("# Title\n\n- one\n- two\n\n**bold** and *italic*");

        $this->assertStringContainsString('<h1>Title</h1>', $html);
        $this->assertStringContainsString('<li>one</li>', $html);
        $this->assertStringContainsString('<strong>bold</strong>', $html);
        $this->assertStringContainsString('<em>italic</em>', $html);
    }

    public function testEscapesRawHtml(): void
    {
        $html = (new MarkdownConverter())->toHtml('<script>alert(1)</script>');
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }
}
