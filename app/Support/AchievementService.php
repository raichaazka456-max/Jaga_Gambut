<?php

namespace App\Support;

use App\Models\Score;
use App\Models\User;

class AchievementService
{
    


    public static function forUser(User $user): array
    {
        $scores = Score::where('user_id', $user->id)->get();
        $dragScores = $scores->where('type', 'dragdrop');
        $quizScores = $scores->where('type', 'quiz');

        $dragBest = (int) ($dragScores->max('points') ?? 0);
        $quizBest = (int) ($quizScores->max('points') ?? 0);
        $dragMax = 100;
        $quizMax = 100;

        $leaderboard = Score::leaderboard();
        $rankIndex = $leaderboard->search(fn ($row) => $row['user_id'] == $user->id);
        $rank = $rankIndex === false ? null : $rankIndex + 1;

        $rules = [
            ['id'=>'penjaga-pertama','name'=>'Penjaga Pertama','description'=>'Selesaikan aktivitas pertama di Jaga Gambut.','icon'=>'🌱','earned'=>$scores->isNotEmpty()],
            ['id'=>'master-kuis','name'=>'Master Kuis Aksi 3R','description'=>'Dapatkan skor sempurna (100) pada Kuis Aksi 3R.','icon'=>'🏆','earned'=>$quizBest >= $quizMax],
            ['id'=>'pahlawan-gambut','name'=>'Pahlawan Lahan Basah','description'=>'Selesaikan Misi Drag & Drop dengan skor sempurna (100).','icon'=>'🌊','earned'=>$dragBest >= $dragMax],
            ['id'=>'penjelajah-konsisten','name'=>'Penjelajah Konsisten','description'=>'Selesaikan minimal 5 percobaan aktivitas.','icon'=>'🧭','earned'=>$scores->count() >= 5],
            ['id'=>'puncak-klasemen','name'=>'Puncak Klasemen','description'=>'Raih peringkat pertama di papan peringkat.','icon'=>'🥇','earned'=>$rank === 1],
            ['id'=>'ahli-kuis','name'=>'Ahli Kuis','description'=>'Selesaikan Kuis Aksi 3R sebanyak 3 kali.','icon'=>'📚','earned'=>$quizScores->count() >= 3],
            ['id'=>'pemecah-masalah','name'=>'Pemecah Masalah','description'=>'Selesaikan Misi Drag & Drop sebanyak 3 kali.','icon'=>'🧩','earned'=>$dragScores->count() >= 3],
            ['id'=>'detektif-karbon','name'=>'Detektif Karbon','description'=>'Raih skor minimal 70 pada Kuis Aksi 3R.','icon'=>'🔎','earned'=>$quizBest >= 70],
            ['id'=>'pendukung-ekosistem','name'=>'Pendukung Ekosistem','description'=>'Raih skor minimal 70 pada Misi Drag & Drop.','icon'=>'🌳','earned'=>$dragBest >= 70],
            ['id'=>'juara-konservasi','name'=>'Juara Konservasi','description'=>'Kumpulkan total skor terbaik Kuis 3R dan Misi minimal 140 poin.','icon'=>'🏅','earned'=>($dragBest + $quizBest) >= 140],
            ['id'=>'pendidik-gambut','name'=>'Pendidik Gambut','description'=>'Selesaikan Kuis Aksi 3R dan Misi Drag & Drop.','icon'=>'📖','earned'=>$dragScores->isNotEmpty() && $quizScores->isNotEmpty()],
            ['id'=>'ahli-mitigasi','name'=>'Ahli Mitigasi','description'=>'Raih skor sempurna pada Kuis Aksi 3R dan Misi Interaktif.','icon'=>'🛡️','earned'=>$quizBest >= $quizMax && $dragBest >= $dragMax],
        ];

        $earnedCount = collect($rules)->where('earned', true)->count();

        return [
            'items' => $rules,
            'earnedCount' => $earnedCount,
            'totalCount' => count($rules),
            'rank' => $rank,
        ];
    }
}
