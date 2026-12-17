<?php

declare(strict_types=1);

namespace App;

use App\Http\View;
use App\Tools\Converter;
use App\Tools\ImageResizer;
use App\Tools\MarkdownConverter;
use App\Tools\PasswordTool;
use App\Tools\Quiz;

final class App
{
    private View $view;

    public function __construct(private readonly string $root)
    {
        $this->view = new View($root);
    }

    public function handle(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = rtrim($path, '/') ?: '/';

        match (true) {
            $method === 'GET' && $path === '/' => $this->page('home', ['title' => 'Dev Toolbox']),
            $method === 'GET' && $path === '/converter' => $this->converter(null),
            $method === 'POST' && $path === '/converter' => $this->converter($_POST),
            $method === 'GET' && $path === '/password' => $this->password(null),
            $method === 'POST' && $path === '/password' => $this->password($_POST),
            $method === 'GET' && $path === '/markdown' => $this->markdown(null),
            $method === 'POST' && $path === '/markdown' => $this->markdown($_POST),
            $method === 'GET' && $path === '/quiz' => $this->quiz(null),
            $method === 'POST' && $path === '/quiz' => $this->quiz($_POST),
            $method === 'GET' && $path === '/image' => $this->image(null),
            $method === 'POST' && $path === '/image' => $this->image($_POST),
            $method === 'GET' && $path === '/pomodoro' => $this->page('pomodoro', ['title' => 'Pomodoro']),
            $method === 'GET' && preg_match('#^/downloads/([a-zA-Z0-9._-]+)$#', $path, $m) === 1 => $this->download($m[1]),
            default => $this->html($this->view->render('home', [
                'title' => 'Not found',
                'error' => 'Page not found.',
            ]), 404),
        };
    }

    /** @param array<string, mixed> $data */
    private function page(string $template, array $data): void
    {
        $this->html($this->view->render($template, $data));
    }

    /** @param array<string, mixed>|null $post */
    private function converter(?array $post): void
    {
        $tool = new Converter();
        $mode = is_array($post) ? (string) ($post['mode'] ?? 'base64_encode') : 'base64_encode';
        $input = is_array($post) ? (string) ($post['input'] ?? '') : '';
        $result = null;

        if (is_array($post)) {
            $result = $tool->convert($mode, $input);
        }

        $this->html($this->view->render('converter', [
            'title' => 'Converter',
            'modes' => $tool->modes(),
            'mode' => $mode,
            'input' => $input,
            'result' => $result,
        ]));
    }

    /** @param array<string, mixed>|null $post */
    private function password(?array $post): void
    {
        $tool = new PasswordTool();
        $generated = null;
        $analysis = null;
        $length = 16;
        $flags = ['upper' => true, 'lower' => true, 'digits' => true, 'symbols' => true];

        if (is_array($post)) {
            $action = (string) ($post['action'] ?? 'generate');
            if ($action === 'generate') {
                $length = (int) ($post['length'] ?? 16);
                $flags = [
                    'upper' => !empty($post['upper']),
                    'lower' => !empty($post['lower']),
                    'digits' => !empty($post['digits']),
                    'symbols' => !empty($post['symbols']),
                ];
                $generated = $tool->generate($length, $flags['upper'], $flags['lower'], $flags['digits'], $flags['symbols']);
                $analysis = $tool->analyze($generated);
            } else {
                $candidate = (string) ($post['candidate'] ?? '');
                $analysis = $tool->analyze($candidate);
                $generated = $candidate;
            }
        }

        $this->html($this->view->render('password', [
            'title' => 'Password tool',
            'generated' => $generated,
            'analysis' => $analysis,
            'length' => $length,
            'flags' => $flags,
        ]));
    }

    /** @param array<string, mixed>|null $post */
    private function markdown(?array $post): void
    {
        $source = is_array($post) ? (string) ($post['markdown'] ?? '') : "# Hello\n\nWrite **Markdown** on the left.";
        $html = (new MarkdownConverter())->toHtml($source);

        $this->html($this->view->render('markdown', [
            'title' => 'Markdown converter',
            'source' => $source,
            'html' => $html,
        ]));
    }

    /** @param array<string, mixed>|null $post */
    private function quiz(?array $post): void
    {
        $quiz = new Quiz();
        $result = null;
        if (is_array($post)) {
            $answers = is_array($post['answers'] ?? null) ? $post['answers'] : [];
            $result = $quiz->grade($answers);
        }

        $this->html($this->view->render('quiz', [
            'title' => 'Dev quiz',
            'questions' => $quiz->questions(),
            'result' => $result,
        ]));
    }

    /** @param array<string, mixed>|null $post */
    private function image(?array $post): void
    {
        $message = null;
        $error = null;
        $download = null;
        $meta = null;

        if (is_array($post)) {
            $width = (int) ($post['width'] ?? 800);
            $height = (int) ($post['height'] ?? 600);
            $keepRatio = !empty($post['keep_ratio']);

            if (!isset($_FILES['image']) || !is_array($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $error = 'Please choose an image to upload.';
            } else {
                $tmp = (string) $_FILES['image']['tmp_name'];
                $original = (string) ($_FILES['image']['name'] ?? 'image.jpg');
                $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION) ?: 'jpg');
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    $error = 'Allowed types: JPG, PNG, WEBP, GIF.';
                } else {
                    $token = bin2hex(random_bytes(8));
                    $safeName = $token . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
                    $dest = $this->root . '/storage/uploads/' . $safeName;
                    $result = (new ImageResizer())->resize($tmp, $dest, $width, $height, $keepRatio);
                    if (!$result['ok']) {
                        $error = $result['error'] ?? 'Resize failed.';
                    } else {
                        $message = 'Image resized successfully.';
                        $download = '/downloads/' . $safeName;
                        $meta = ['width' => $result['width'], 'height' => $result['height']];
                    }
                }
            }
        }

        $this->html($this->view->render('image', [
            'title' => 'Image resizer',
            'message' => $message,
            'error' => $error,
            'download' => $download,
            'meta' => $meta,
        ]));
    }

    private function download(string $filename): void
    {
        $path = $this->root . '/storage/uploads/' . $filename;
        if (!is_file($path)) {
            $this->html($this->view->render('home', ['title' => 'Not found', 'error' => 'File not found.']), 404);
            return;
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }

    private function html(string $body, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo $body;
    }
}
