<?php

declare(strict_types=1);

namespace App\Tools;

final class Quiz
{
    /** @return list<array{id: string, question: string, options: list<string>, answer: int, explanation: string}> */
    public function questions(): array
    {
        return [
            [
                'id' => 'q1',
                'question' => 'Which HTTP status means “created”?',
                'options' => ['200', '201', '204', '301'],
                'answer' => 1,
                'explanation' => '201 Created is returned when a resource was successfully created.',
            ],
            [
                'id' => 'q2',
                'question' => 'What does PDO stand for in PHP?',
                'options' => ['PHP Data Object', 'PHP Database Overlay', 'Persistent Data Output', 'Prepared Data Operator'],
                'answer' => 0,
                'explanation' => 'PDO is PHP Data Objects — a database abstraction layer.',
            ],
            [
                'id' => 'q3',
                'question' => 'Which Git command creates a new branch and switches to it?',
                'options' => ['git branch -m', 'git switch -c', 'git merge', 'git stash'],
                'answer' => 1,
                'explanation' => '`git switch -c name` creates and checks out the branch.',
            ],
            [
                'id' => 'q4',
                'question' => 'In Docker Compose, what does `depends_on` guarantee?',
                'options' => ['App readiness', 'Start order only', 'Health checks', 'Network isolation'],
                'answer' => 1,
                'explanation' => 'By default it only controls start order, not that the dependency is ready.',
            ],
            [
                'id' => 'q5',
                'question' => 'Which CSS unit scales with the root font size?',
                'options' => ['px', 'em', 'rem', 'vh'],
                'answer' => 2,
                'explanation' => '`rem` is relative to the root element font size.',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $answers map of question id => option index
     * @return array{score: int, total: int, details: list<array{id: string, correct: bool, explanation: string}>}
     */
    public function grade(array $answers): array
    {
        $details = [];
        $score = 0;
        $questions = $this->questions();

        foreach ($questions as $question) {
            $picked = isset($answers[$question['id']]) ? (int) $answers[$question['id']] : -1;
            $correct = $picked === $question['answer'];
            if ($correct) {
                $score++;
            }
            $details[] = [
                'id' => $question['id'],
                'correct' => $correct,
                'explanation' => $question['explanation'],
            ];
        }

        return [
            'score' => $score,
            'total' => count($questions),
            'details' => $details,
        ];
    }
}
