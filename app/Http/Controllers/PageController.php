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
        return view('materi', ['materi' => config('gambut.materi')]);
    }

    public function materiDetail(string $key)
    {
        $materi = collect(config('gambut.materi'))->firstWhere('key', $key);

        abort_unless($materi, 404);

        $allMateri = config('gambut.materi');
        $currentIndex = collect($allMateri)->search(fn ($item) => $item['key'] === $key);

        return view('pages.materi-detail', [
            'materiItem' => $materi,
            'allMateri' => $allMateri,
            'currentIndex' => $currentIndex,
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
