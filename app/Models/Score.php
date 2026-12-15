<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    protected $fillable = ['user_id', 'type', 'points', 'max_points'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    
    public static function subbabTypes(): array
    {
        return array_map(
            fn (array $m) => 'subbab_' . $m['key'],
            config('gambut.materi', [])
        );
    }

    
    public static function labelForType(string $type): string
    {
        if ($type === 'dragdrop') return 'Misi Drag & Drop';
        if ($type === 'quiz') return 'Kuis Aksi 3R';
        if ($type === 'evaluasi') return 'Kuis Evaluasi Akhir';

        if (str_starts_with($type, 'subbab_')) {
            $key = substr($type, 7);
            $materi = collect(config('gambut.materi', []))->firstWhere('key', $key);
            return $materi ? 'Sub-Bab: ' . $materi['title'] : 'Kuis Sub-Bab';
        }

        return $type;
    }

    
    public static function leaderboard()
    {
        $rows = static::selectRaw('user_id, type, MAX(points) as best')
            ->groupBy('user_id', 'type')
            ->get()
            ->groupBy('user_id');

        $names = User::whereIn('id', $rows->keys())->pluck('name', 'id');
        $subbabTypes = static::subbabTypes();

        return $rows->map(function ($g, $id) use ($names, $subbabTypes) {
            $dd = (int) ($g->firstWhere('type', 'dragdrop')?->best ?? 0);
            $qz = (int) ($g->firstWhere('type', 'quiz')?->best ?? 0);
            $ev = (int) ($g->firstWhere('type', 'evaluasi')?->best ?? 0);

            $subbabScores = $g->whereIn('type', $subbabTypes);
            $subbabTotal = (int) $subbabScores->sum('best');
            $subbabDone = $subbabScores->count();

            return [
                'user_id' => $id,
                'name' => $names[$id] ?? '-',
                'dragdrop' => $dd,
                'subbab' => $subbabTotal,
                'subbab_done' => $subbabDone,
                'evaluasi' => $ev,
                'quiz' => $qz,
                'total' => $dd + $subbabTotal + $ev + $qz,
            ];
        })->sortByDesc('total')->values();
    }
}
