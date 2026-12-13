<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Support\AchievementService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScoreController extends Controller
{
    
    public function store(Request $request)
    {
        $allowedTypes = array_merge(
            ['dragdrop', 'quiz', 'evaluasi'],
            Score::subbabTypes()
        );

        $d = $request->validate([
            'type' => ['required', 'string', Rule::in($allowedTypes)],
            'points' => 'nullable|integer',
            'answers' => 'nullable|array',
        ]);

        $max = 100;

        if ($d['type'] === 'dragdrop') {
            $points = max(0, min((int) ($d['points'] ?? 0), $max));
        } else {
            
            $questions = $this->resolveQuizQuestions($d['type']);
            $total = count($questions);
            $correct = 0;

            foreach ($questions as $i => $q) {
                if (($d['answers'][$i] ?? null) === $q['answer']) {
                    $correct++;
                }
            }

            $points = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
        }

        Score::create([
            'user_id' => $request->user()->id,
            'type' => $d['type'],
            'points' => $points,
            'max_points' => $max,
        ]);

        return response()->json(['ok' => true, 'points' => $points, 'max' => $max]);
    }

    private function resolveQuizQuestions(string $type): array
    {
        if ($type === 'quiz') {
            return config('gambut.quiz', []);
        }

        if ($type === 'evaluasi') {
            return config('gambut.evaluasi_quiz', []);
        }

        if (str_starts_with($type, 'subbab_')) {
            $key = substr($type, 7);
            return config("gambut.subbab_quizzes.{$key}", []);
        }

        return [];
    }

    public function dashboard(Request $request)
    {
        $uid = $request->user()->id;
        $best = fn ($t) => (int) Score::where('user_id', $uid)->where('type', $t)->max('points');
        $board = Score::leaderboard();
        $rank = $board->search(fn ($r) => $r['user_id'] == $uid);
        $myBoard = $rank !== false ? $board[$rank] : null;

        return view('dashboard', [
            'dragdrop' => $best('dragdrop'),
            'quiz' => $best('quiz'),
            'evaluasi' => $best('evaluasi'),
            'subbab' => $myBoard['subbab'] ?? 0,
            'subbabDone' => $myBoard['subbab_done'] ?? 0,
            'subbabCount' => count(Score::subbabTypes()),
            'plays' => Score::where('user_id', $uid)->count(),
            'rank' => $rank === false ? null : $rank + 1,
            'players' => $board->count(),
            'maxDrag' => 100,
            'maxQuiz' => 100,
            'history' => Score::where('user_id', $uid)->latest()->limit(10)->get(),
            'achievements' => AchievementService::forUser($request->user()),
        ]);
    }

    public function leaderboard()
    {
        return view('leaderboard', [
            'rows' => Score::leaderboard()->take(20),
            'subbabCount' => count(Score::subbabTypes()),
        ]);
    }
}
