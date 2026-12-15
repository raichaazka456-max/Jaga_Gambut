<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class GuruDashboardController extends Controller
{
    public function index(Request $request)
    {
        $guru = $request->user();
        $subbabTypes = Score::subbabTypes();
        $subbabCount = count($subbabTypes);

        $studentUsers = User::query()
            ->where('role', User::ROLE_SISWA)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'created_at']);

        $studentIds = $studentUsers->pluck('id');

        $bestByUser = Score::query()
            ->whereIn('user_id', $studentIds)
            ->selectRaw('user_id, type, MAX(points) as best, COUNT(*) as attempts, MAX(created_at) as last_played_at')
            ->groupBy('user_id', 'type')
            ->get()
            ->groupBy('user_id');

        $students = $studentUsers->map(function (User $student) use ($bestByUser, $subbabTypes) {
            $rows = $bestByUser->get($student->id, collect());

            $dragdrop = (int) ($rows->firstWhere('type', 'dragdrop')?->best ?? 0);
            $quiz = (int) ($rows->firstWhere('type', 'quiz')?->best ?? 0);
            $evaluasi = (int) ($rows->firstWhere('type', 'evaluasi')?->best ?? 0);

            $subbabScores = $rows->whereIn('type', $subbabTypes);
            $subbabTotal = (int) $subbabScores->sum('best');
            $subbabDone = $subbabScores->count();
            $attempts = (int) $rows->sum('attempts');

            $latestTimestamp = $rows->max('last_played_at');

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'dragdrop' => $dragdrop,
                'subbab' => $subbabTotal,
                'subbab_done' => $subbabDone,
                'evaluasi' => $evaluasi,
                'quiz' => $quiz,
                'total' => $dragdrop + $subbabTotal + $evaluasi + $quiz,
                'attempts' => $attempts,
                'last_played_at' => $latestTimestamp ? Carbon::parse($latestTimestamp) : null,
            ];
        })->sortBy([
            ['total', 'desc'],
            ['name', 'asc'],
        ])->values();

        $totalStoredScores = Score::query()
            ->whereIn('user_id', $studentIds)
            ->count();

        $totalAccumulatedPoints = (int) Score::query()
            ->whereIn('user_id', $studentIds)
            ->sum('points');

        $activeStudentsCount = $students->where('attempts', '>', 0)->count();

        $recentScores = Score::query()
            ->with('user:id,name,email,role')
            ->whereIn('user_id', $studentIds)
            ->latest()
            ->limit(20)
            ->get();

        return view('guru.dashboard', [
            'guru' => $guru,
            'studentCount' => $studentUsers->count(),
            'activeStudentsCount' => $activeStudentsCount,
            'totalStoredScores' => $totalStoredScores,
            'totalAccumulatedPoints' => $totalAccumulatedPoints,
            'subbabCount' => $subbabCount,
            'students' => $students,
            'recentScores' => $recentScores,
        ]);
    }
}
