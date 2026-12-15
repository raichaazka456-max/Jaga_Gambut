<?php

namespace App\Support;

use App\Models\QuizQuestion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class QuizBank
{
    public static function scopes(): array
    {
        $scopes = [
            'quiz' => [
                'scope' => 'quiz',
                'label' => 'Kuis Aksi 3R',
                'option_count' => 5,
                'has_bab' => false,
            ],
            'evaluasi' => [
                'scope' => 'evaluasi',
                'label' => 'Kuis Evaluasi Akhir (Bab 1–6)',
                'option_count' => 4,
                'has_bab' => true,
            ],
        ];

        foreach (config('gambut.materi', []) as $index => $materi) {
            $scope = 'subbab_' . $materi['key'];
            $scopes[$scope] = [
                'scope' => $scope,
                'label' => 'Sub-Bab ' . ($index + 1) . ': ' . $materi['title'],
                'option_count' => 4,
                'has_bab' => false,
            ];
        }

        return $scopes;
    }

    public static function isValidScope(string $scope): bool
    {
        return array_key_exists($scope, static::scopes());
    }

    public static function meta(string $scope): ?array
    {
        return static::scopes()[$scope] ?? null;
    }

    public static function defaultQuestions(string $scope): array
    {
        if ($scope === 'quiz') {
            return config('gambut.quiz', []);
        }

        if ($scope === 'evaluasi') {
            return config('gambut.evaluasi_quiz', []);
        }

        if (str_starts_with($scope, 'subbab_')) {
            $key = substr($scope, 7);
            return config("gambut.subbab_quizzes.{$key}", []);
        }

        return [];
    }

    public static function isCustomized(string $scope): bool
    {
        if (! Schema::hasTable('quiz_questions')) {
            return false;
        }

        return QuizQuestion::query()->where('scope', $scope)->exists();
    }

    public static function forScope(string $scope): array
    {
        if (Schema::hasTable('quiz_questions')) {
            $custom = QuizQuestion::query()
                ->where('scope', $scope)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($custom->isNotEmpty()) {
                return $custom->map->toQuizArray()->values()->all();
            }
        }

        return static::defaultQuestions($scope);
    }

    public static function ensureSeededFromDefault(string $scope): void
    {
        if (static::isCustomized($scope)) {
            return;
        }

        $defaults = static::defaultQuestions($scope);

        DB::transaction(function () use ($scope, $defaults) {
            foreach ($defaults as $index => $q) {
                QuizQuestion::create([
                    'scope' => $scope,
                    'bab_label' => $q['bab'] ?? null,
                    'question' => $q['q'],
                    'options' => array_values($q['options'] ?? []),
                    'answer' => (int) ($q['answer'] ?? 0),
                    'explanation' => $q['exp'] ?? '',
                    'sort_order' => $index + 1,
                ]);
            }
        });
    }

    public static function resetScope(string $scope): void
    {
        QuizQuestion::query()->where('scope', $scope)->delete();
    }
}
