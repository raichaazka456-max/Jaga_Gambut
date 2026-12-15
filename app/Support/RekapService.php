<?php

namespace App\Support;

use App\Models\Score;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RekapService
{
    public static function kkm(): int
    {
        return max(0, min(100, (int) config('gambut.guru.kkm', 75)));
    }

    public static function activityDefinitions(): array
    {
        $items = [
            [
                'type' => 'dragdrop',
                'label' => 'Misi Drag & Drop',
                'short' => 'Misi',
            ],
        ];

        foreach (config('gambut.materi', []) as $index => $materi) {
            $items[] = [
                'type' => 'subbab_' . $materi['key'],
                'label' => 'Bab ' . ($index + 1) . ': ' . $materi['title'],
                'short' => 'Bab ' . ($index + 1),
            ];
        }

        $items[] = [
            'type' => 'evaluasi',
            'label' => 'Evaluasi Akhir',
            'short' => 'Evaluasi',
        ];
        $items[] = [
            'type' => 'quiz',
            'label' => 'Kuis Aksi 3R',
            'short' => 'Kuis 3R',
        ];

        return $items;
    }

    public static function buildDashboardData(array $filters = []): array
    {
        $kkm = static::kkm();
        $activities = static::activityDefinitions();
        $subbabTypes = Score::subbabTypes();
        $subbabCount = count($subbabTypes);

        $search = trim((string) ($filters['search'] ?? ''));
        $kelas = trim((string) ($filters['kelas'] ?? ''));
        $status = trim((string) ($filters['status'] ?? 'all'));

        $studentUsers = User::query()
            ->where('role', User::ROLE_SISWA)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'kelas', 'created_at']);

        $availableClasses = $studentUsers
            ->pluck('kelas')
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->unique()
            ->sort()
            ->values();

        $allStudentIds = $studentUsers->pluck('id');

        $groupedScores = Score::query()
            ->whereIn('user_id', $allStudentIds)
            ->selectRaw('user_id, type, MAX(points) as best, COUNT(*) as attempts, MAX(created_at) as last_played_at')
            ->groupBy('user_id', 'type')
            ->get()
            ->groupBy('user_id');

        $allStudents = $studentUsers->map(function (User $student) use ($groupedScores, $subbabTypes, $kkm) {
            $rows = $groupedScores->get($student->id, collect());

            $dragdropRow = $rows->firstWhere('type', 'dragdrop');
            $quizRow = $rows->firstWhere('type', 'quiz');
            $evaluasiRow = $rows->firstWhere('type', 'evaluasi');

            $dragdrop = (int) ($dragdropRow?->best ?? 0);
            $quiz = (int) ($quizRow?->best ?? 0);
            $evaluasi = (int) ($evaluasiRow?->best ?? 0);

            $subbabMap = [];
            foreach ($subbabTypes as $subbabType) {
                $row = $rows->firstWhere('type', $subbabType);
                $subbabMap[$subbabType] = $row ? (int) $row->best : null;
            }

            $subbabScores = $rows->whereIn('type', $subbabTypes);
            $subbabTotal = (int) $subbabScores->sum('best');
            $subbabDone = $subbabScores->count();
            $attempts = (int) $rows->sum('attempts');

            $attemptedBestValues = $rows->pluck('best')->map(fn ($v) => (int) $v);
            $averageScore = $attemptedBestValues->isNotEmpty()
                ? round($attemptedBestValues->avg(), 1)
                : 0.0;

            $kkmStatus = match (true) {
                $attempts === 0 => 'belum',
                $averageScore >= $kkm => 'tuntas',
                default => 'belum_tuntas',
            };

            $latestTimestamp = $rows->max('last_played_at');

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'kelas' => $student->kelas,
                'dragdrop' => $dragdrop,
                'dragdrop_done' => $dragdropRow !== null,
                'subbab' => $subbabTotal,
                'subbab_done' => $subbabDone,
                'subbab_map' => $subbabMap,
                'evaluasi' => $evaluasi,
                'evaluasi_done' => $evaluasiRow !== null,
                'quiz' => $quiz,
                'quiz_done' => $quizRow !== null,
                'total' => $dragdrop + $subbabTotal + $evaluasi + $quiz,
                'average_score' => $averageScore,
                'kkm_status' => $kkmStatus,
                'attempts' => $attempts,
                'last_played_at' => $latestTimestamp ? Carbon::parse($latestTimestamp) : null,
                'activity_bests' => $rows->mapWithKeys(fn ($r) => [$r->type => (int) $r->best])->all(),
            ];
        });

        $filteredStudents = $allStudents
            ->when($search !== '', function (Collection $collection) use ($search) {
                $needle = mb_strtolower($search);
                return $collection->filter(function (array $student) use ($needle) {
                    return str_contains(mb_strtolower($student['name']), $needle)
                        || str_contains(mb_strtolower($student['email']), $needle)
                        || str_contains(mb_strtolower((string) ($student['kelas'] ?? '')), $needle);
                });
            })
            ->when($kelas !== '', function (Collection $collection) use ($kelas) {
                if ($kelas === '__none__') {
                    return $collection->filter(fn (array $s) => empty($s['kelas']));
                }

                return $collection->where('kelas', $kelas);
            })
            ->when($status !== '' && $status !== 'all', function (Collection $collection) use ($status) {
                return match ($status) {
                    'active' => $collection->where('attempts', '>', 0),
                    'inactive' => $collection->where('attempts', 0),
                    'tuntas' => $collection->where('kkm_status', 'tuntas'),
                    'belum_tuntas' => $collection->where('kkm_status', 'belum_tuntas'),
                    default => $collection,
                };
            })
            ->sortBy([
                ['total', 'desc'],
                ['name', 'asc'],
            ])
            ->values();

        $filteredIds = $filteredStudents->pluck('id');

        $totalStoredScores = $filteredIds->isNotEmpty()
            ? Score::query()->whereIn('user_id', $filteredIds)->count()
            : 0;

        $totalAccumulatedPoints = $filteredIds->isNotEmpty()
            ? (int) Score::query()->whereIn('user_id', $filteredIds)->sum('points')
            : 0;

        $activeStudentsCount = $filteredStudents->where('attempts', '>', 0)->count();
        $tuntasCount = $filteredStudents->where('kkm_status', 'tuntas')->count();

        $activityStats = collect($activities)->map(function (array $activity) use ($filteredStudents, $kkm) {
            $type = $activity['type'];
            $scores = $filteredStudents
                ->map(fn (array $student) => $student['activity_bests'][$type] ?? null)
                ->filter(fn ($score) => $score !== null)
                ->values();

            $attemptedCount = $scores->count();
            $tuntasActivityCount = $scores->filter(fn (int $score) => $score >= $kkm)->count();

            return [
                'type' => $type,
                'label' => $activity['label'],
                'short' => $activity['short'],
                'attempted_count' => $attemptedCount,
                'average' => $attemptedCount > 0 ? round($scores->avg(), 1) : 0.0,
                'tuntas_count' => $tuntasActivityCount,
                'tuntas_rate' => $attemptedCount > 0 ? round(($tuntasActivityCount / $attemptedCount) * 100, 1) : 0.0,
            ];
        })->values();

        $recentScores = $filteredIds->isNotEmpty()
            ? Score::query()
                ->with('user:id,name,email,kelas,role')
                ->whereIn('user_id', $filteredIds)
                ->latest()
                ->limit(20)
                ->get()
            : collect();

        return [
            'kkm' => $kkm,
            'filters' => [
                'search' => $search,
                'kelas' => $kelas,
                'status' => $status,
            ],
            'availableClasses' => $availableClasses,
            'hasStudentsWithoutClass' => $allStudents->contains(fn (array $s) => empty($s['kelas'])),
            'totalRegisteredStudents' => $allStudents->count(),
            'studentCount' => $filteredStudents->count(),
            'activeStudentsCount' => $activeStudentsCount,
            'tuntasCount' => $tuntasCount,
            'totalStoredScores' => $totalStoredScores,
            'totalAccumulatedPoints' => $totalAccumulatedPoints,
            'subbabCount' => $subbabCount,
            'activities' => $activities,
            'activityStats' => $activityStats,
            'students' => $filteredStudents,
            'recentScores' => $recentScores,
        ];
    }

    public static function buildStudentDetail(User $student): array
    {
        $kkm = static::kkm();
        $activities = static::activityDefinitions();

        $grouped = Score::query()
            ->where('user_id', $student->id)
            ->selectRaw('type, MAX(points) as best, COUNT(*) as attempts, MAX(created_at) as last_played_at')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $activityRows = collect($activities)->map(function (array $activity) use ($grouped, $kkm) {
            $row = $grouped->get($activity['type']);
            $best = $row ? (int) $row->best : null;

            $status = match (true) {
                $best === null => 'belum',
                $best >= $kkm => 'tuntas',
                default => 'belum_tuntas',
            };

            return [
                'type' => $activity['type'],
                'label' => $activity['label'],
                'short' => $activity['short'],
                'best' => $best ?? 0,
                'attempted' => $row !== null,
                'attempts' => (int) ($row?->attempts ?? 0),
                'status' => $status,
                'last_played_at' => $row?->last_played_at ? Carbon::parse($row->last_played_at) : null,
            ];
        });

        $attempted = $activityRows->where('attempted', true);
        $totalBest = (int) $activityRows->sum('best');
        $averageBest = $attempted->isNotEmpty() ? round($attempted->avg('best'), 1) : 0.0;
        $totalAttempts = (int) $activityRows->sum('attempts');

        $kkmStatus = match (true) {
            $totalAttempts === 0 => 'belum',
            $averageBest >= $kkm => 'tuntas',
            default => 'belum_tuntas',
        };

        return [
            'student' => $student,
            'kkm' => $kkm,
            'activityRows' => $activityRows,
            'totalBest' => $totalBest,
            'averageBest' => $averageBest,
            'totalAttempts' => $totalAttempts,
            'kkmStatus' => $kkmStatus,
            'achievements' => AchievementService::forUser($student),
            'history' => Score::query()->where('user_id', $student->id)->latest()->limit(50)->get(),
        ];
    }
}
