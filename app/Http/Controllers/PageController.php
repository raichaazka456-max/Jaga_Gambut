<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function materi()
    {
        return view('materi', [
            'materi' => config('gambut.materi'),
            'subbabQuizzes' => config('gambut.subbab_quizzes', []),
            'evaluasiCount' => count(config('gambut.evaluasi_quiz', [])),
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
        $subbabQuiz = config("gambut.subbab_quizzes.{$key}", []);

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
            'evaluasiQuiz' => config('gambut.evaluasi_quiz', []),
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
        return view('pages.kuis');
    }
}
