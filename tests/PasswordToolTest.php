<?php

declare(strict_types=1);

namespace Tests;

use App\Tools\PasswordTool;
use PHPUnit\Framework\TestCase;

final class PasswordToolTest extends TestCase
{
    public function testGenerateRespectsLengthAndCharset(): void
    {
        $tool = new PasswordTool();
        $password = $tool->generate(20, true, true, true, false);

        $this->assertSame(20, strlen($password));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]+$/', $password);
    }

    public function testAnalyzeScoresWeakAndStrong(): void
    {
        $tool = new PasswordTool();
        $weak = $tool->analyze('abc');
        $strong = $tool->analyze('Tr0ub4dor&3xample!');

        $this->assertSame('weak', $weak['label']);
        $this->assertGreaterThan($weak['score'], $strong['score']);
    }
}
