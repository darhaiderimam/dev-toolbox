<?php

declare(strict_types=1);

namespace App\Tools;

final class Converter
{
    /** @return array{ok: bool, output: string, error?: string} */
    public function convert(string $mode, string $input): array
    {
        return match ($mode) {
            'base64_encode' => ['ok' => true, 'output' => base64_encode($input)],
            'base64_decode' => $this->base64Decode($input),
            'url_encode' => ['ok' => true, 'output' => rawurlencode($input)],
            'url_decode' => ['ok' => true, 'output' => rawurldecode($input)],
            'html_encode' => ['ok' => true, 'output' => htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')],
            'html_decode' => ['ok' => true, 'output' => html_entity_decode($input, ENT_QUOTES | ENT_HTML5, 'UTF-8')],
            'json_pretty' => $this->jsonPretty($input),
            'json_minify' => $this->jsonMinify($input),
            'md5' => ['ok' => true, 'output' => hash('md5', $input)],
            'sha256' => ['ok' => true, 'output' => hash('sha256', $input)],
            'slug' => ['ok' => true, 'output' => $this->slugify($input)],
            'uppercase' => ['ok' => true, 'output' => mb_strtoupper($input)],
            'lowercase' => ['ok' => true, 'output' => mb_strtolower($input)],
            default => ['ok' => false, 'output' => '', 'error' => 'Unknown conversion mode.'],
        };
    }

    /** @return list<string> */
    public function modes(): array
    {
        return [
            'base64_encode', 'base64_decode',
            'url_encode', 'url_decode',
            'html_encode', 'html_decode',
            'json_pretty', 'json_minify',
            'md5', 'sha256',
            'slug', 'uppercase', 'lowercase',
        ];
    }

    /** @return array{ok: bool, output: string, error?: string} */
    private function base64Decode(string $input): array
    {
        $decoded = base64_decode($input, true);
        if ($decoded === false) {
            return ['ok' => false, 'output' => '', 'error' => 'Invalid Base64 input.'];
        }

        return ['ok' => true, 'output' => $decoded];
    }

    /** @return array{ok: bool, output: string, error?: string} */
    private function jsonPretty(string $input): array
    {
        $data = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['ok' => false, 'output' => '', 'error' => 'Invalid JSON: ' . json_last_error_msg()];
        }

        return [
            'ok' => true,
            'output' => (string) json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }

    /** @return array{ok: bool, output: string, error?: string} */
    private function jsonMinify(string $input): array
    {
        $data = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['ok' => false, 'output' => '', 'error' => 'Invalid JSON: ' . json_last_error_msg()];
        }

        return [
            'ok' => true,
            'output' => (string) json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }

    private function slugify(string $input): string
    {
        $slug = mb_strtolower(trim($input));
        $slug = preg_replace('/[^a-z0-9]+/u', '-', $slug) ?? '';
        return trim($slug, '-');
    }
}
