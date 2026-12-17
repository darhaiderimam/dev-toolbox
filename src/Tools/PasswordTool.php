<?php

declare(strict_types=1);

namespace App\Tools;

/**
 * Generates random passwords and scores passphrase strength.
 * Intentionally does not attempt to crack or reverse passwords.
 */
final class PasswordTool
{
    public function generate(
        int $length = 16,
        bool $upper = true,
        bool $lower = true,
        bool $digits = true,
        bool $symbols = true
    ): string {
        $length = max(4, min(128, $length));

        $sets = [];
        if ($lower) {
            $sets[] = 'abcdefghijkmnopqrstuvwxyz';
        }
        if ($upper) {
            $sets[] = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        }
        if ($digits) {
            $sets[] = '23456789';
        }
        if ($symbols) {
            $sets[] = '!@#$%^&*()-_=+[]{}';
        }

        if ($sets === []) {
            $sets[] = 'abcdefghijkmnopqrstuvwxyz';
        }

        $password = '';
        foreach ($sets as $set) {
            $password .= $set[random_int(0, strlen($set) - 1)];
        }

        $all = implode('', $sets);
        while (strlen($password) < $length) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }

        return $this->shuffle($password);
    }

    /** @return array{score: int, label: string, tips: list<string>} */
    public function analyze(string $password): array
    {
        $score = 0;
        $tips = [];
        $len = strlen($password);

        if ($len >= 12) {
            $score += 30;
        } elseif ($len >= 8) {
            $score += 18;
            $tips[] = 'Use at least 12 characters.';
        } else {
            $score += 5;
            $tips[] = 'Too short — aim for 12+ characters.';
        }

        if (preg_match('/[a-z]/', $password)) {
            $score += 15;
        } else {
            $tips[] = 'Add lowercase letters.';
        }

        if (preg_match('/[A-Z]/', $password)) {
            $score += 15;
        } else {
            $tips[] = 'Add uppercase letters.';
        }

        if (preg_match('/\d/', $password)) {
            $score += 15;
        } else {
            $tips[] = 'Add digits.';
        }

        if (preg_match('/[^a-zA-Z0-9]/', $password)) {
            $score += 25;
        } else {
            $tips[] = 'Add symbols for more entropy.';
        }

        if (preg_match('/(.)\1{2,}/', $password)) {
            $score -= 10;
            $tips[] = 'Avoid long repeated characters.';
        }

        $score = max(0, min(100, $score));
        $label = match (true) {
            $score >= 80 => 'strong',
            $score >= 55 => 'okay',
            default => 'weak',
        };

        return ['score' => $score, 'label' => $label, 'tips' => array_values(array_unique($tips))];
    }

    private function shuffle(string $value): string
    {
        $chars = str_split($value);
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }
}
