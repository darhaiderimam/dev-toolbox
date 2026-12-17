<?php

declare(strict_types=1);

namespace Tests;

use App\Tools\Converter;
use PHPUnit\Framework\TestCase;

final class ConverterTest extends TestCase
{
    public function testBase64RoundTripAndSlug(): void
    {
        $tool = new Converter();

        $encoded = $tool->convert('base64_encode', 'hello');
        $this->assertTrue($encoded['ok']);
        $decoded = $tool->convert('base64_decode', $encoded['output']);
        $this->assertSame('hello', $decoded['output']);

        $slug = $tool->convert('slug', 'Hello World!');
        $this->assertSame('hello-world', $slug['output']);
    }

    public function testJsonPrettyRejectsInvalid(): void
    {
        $result = (new Converter())->convert('json_pretty', '{bad');
        $this->assertFalse($result['ok']);
        $this->assertNotEmpty($result['error'] ?? '');
    }
}
