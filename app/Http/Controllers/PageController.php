<?php

namespace App\Http\Controllers;

use App\Support\QuizBank;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function materi()
    {
        $materi = config('gambut.materi');
        $subbabQuizzes = [];
        foreach ($materi as $item) {
            $subbabQuizzes[$item['key']] = QuizBank::forScope('subbab_' . $item['key']);
        }

        return view('materi', [
            'materi' => $materi,
            'subbabQuizzes' => $subbabQuizzes,
            'evaluasiCount' => count(QuizBank::forScope('evaluasi')),
        ]);
    }

    public function materiDetail(string $key)
    {
        $allMateri = config('gambut.materi');
        $currentIndex = collect($allMateri)->search(fn ($item) => $item['key'] === $key);

        abort_unless($currentIndex !== false, 404);

        $materi = $allMateri[$currentIndex];
        $prevMateri = $allMateri[$currentIndex - 1] ?? null;
        $nextMateri = $allMateri[$currentIndex + 1] ?? null;
        $subbabQuiz = QuizBank::forScope("subbab_{$key}");

        return view('pages.materi-detail', [
            'materiItem' => $materi,
            'allMateri' => $allMateri,
            'currentIndex' => $currentIndex,
            'prevMateri' => $prevMateri,
            'nextMateri' => $nextMateri,
            'subbabQuiz' => $subbabQuiz,
        ]);
    }

    public function materiEvaluasi()
    {
        return view('pages.evaluasi', [
            'allMateri' => config('gambut.materi'),
            'evaluasiQuiz' => QuizBank::forScope('evaluasi'),
        ]);
    }

    public function simulasi()
    {
        return view('pages.simulasi');
    }

    public function misi()
    {
        return view('pages.misi');
    }

    public function perbandingan()
    {
        return view('pages.perbandingan');
    }

    public function kuis()
    {
        return view('pages.kuis', [
            'quizQuestions' => QuizBank::forScope('quiz'),
        ]);
    }
}
