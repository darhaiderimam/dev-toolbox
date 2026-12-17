<?php

declare(strict_types=1);

namespace App\Tools;

/**
 * Small, dependency-free Markdown subset → safe HTML.
 */
final class MarkdownConverter
{
    public function toHtml(string $markdown): string
    {
        $markdown = str_replace(["\r\n", "\r"], "\n", $markdown);
        $lines = explode("\n", $markdown);
        $html = [];
        $inList = false;
        $inCode = false;
        $codeBuffer = [];

        foreach ($lines as $line) {
            if (str_starts_with($line, '```')) {
                if ($inCode) {
                    $html[] = '<pre><code>' . htmlspecialchars(implode("\n", $codeBuffer), ENT_QUOTES, 'UTF-8') . '</code></pre>';
                    $codeBuffer = [];
                    $inCode = false;
                } else {
                    if ($inList) {
                        $html[] = '</ul>';
                        $inList = false;
                    }
                    $inCode = true;
                }
                continue;
            }

            if ($inCode) {
                $codeBuffer[] = $line;
                continue;
            }

            if (preg_match('/^\s*[-*]\s+(.+)$/', $line, $m)) {
                if (!$inList) {
                    $html[] = '<ul>';
                    $inList = true;
                }
                $html[] = '<li>' . $this->inline($m[1]) . '</li>';
                continue;
            }

            if ($inList) {
                $html[] = '</ul>';
                $inList = false;
            }

            if (preg_match('/^(#{1,3})\s+(.+)$/', $line, $m)) {
                $level = strlen($m[1]);
                $html[] = '<h' . $level . '>' . $this->inline($m[2]) . '</h' . $level . '>';
                continue;
            }

            if (trim($line) === '') {
                $html[] = '';
                continue;
            }

            if (preg_match('/^>\s?(.*)$/', $line, $m)) {
                $html[] = '<blockquote>' . $this->inline($m[1]) . '</blockquote>';
                continue;
            }

            $html[] = '<p>' . $this->inline($line) . '</p>';
        }

        if ($inList) {
            $html[] = '</ul>';
        }
        if ($inCode) {
            $html[] = '<pre><code>' . htmlspecialchars(implode("\n", $codeBuffer), ENT_QUOTES, 'UTF-8') . '</code></pre>';
        }

        return implode("\n", array_filter($html, static fn ($line) => $line !== null));
    }

    private function inline(string $text): string
    {
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text) ?? $text;
        $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text) ?? $text;
        $text = preg_replace('/\*([^*]+)\*/', '<em>$1</em>', $text) ?? $text;
        $text = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/', '<a href="$2" rel="noopener noreferrer" target="_blank">$1</a>', $text) ?? $text;

        return $text;
    }
}
