<?php

declare(strict_types=1);

namespace Tests;

use App\Tools\ImageResizer;
use App\Tools\Quiz;
use PHPUnit\Framework\TestCase;

final class QuizAndImageTest extends TestCase
{
    public function testQuizGrading(): void
    {
        $quiz = new Quiz();
        $questions = $quiz->questions();
        $answers = [];
        foreach ($questions as $question) {
            $answers[$question['id']] = $question['answer'];
        }

        $perfect = $quiz->grade($answers);
        $this->assertSame($perfect['total'], $perfect['score']);

        $wrong = $quiz->grade([$questions[0]['id'] => ($questions[0]['answer'] + 1) % 4]);
        $this->assertSame(0, $wrong['score']);
    }

    public function testImageResizer(): void
    {
        if (!function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD extension not available');
        }

        $src = sys_get_temp_dir() . '/toolbox-src-' . bin2hex(random_bytes(4)) . '.png';
        $dst = sys_get_temp_dir() . '/toolbox-dst-' . bin2hex(random_bytes(4)) . '.png';

        $im = imagecreatetruecolor(400, 200);
        imagepng($im, $src);
        imagedestroy($im);

        $result = (new ImageResizer())->resize($src, $dst, 100, 100, true);
        $this->assertTrue($result['ok']);
        $this->assertSame(100, $result['width']);
        $this->assertSame(50, $result['height']);
        $this->assertFileExists($dst);

        unlink($src);
        unlink($dst);
    }
}
