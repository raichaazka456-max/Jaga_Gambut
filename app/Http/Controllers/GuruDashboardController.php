<?php

namespace App\Http\Controllers;

use App\Exports\RekapExport;
use App\Models\Score;
use App\Models\User;
use App\Support\RekapService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class GuruDashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $data = RekapService::buildDashboardData($filters);

        return view('guru.dashboard', array_merge($data, [
            'guru' => $request->user(),
        ]));
    }

    public function show(User $user)
    {
        abort_unless($user->isSiswa(), 404);

        return view('guru.siswa-detail', RekapService::buildStudentDetail($user));
    }

    public function updateKelas(Request $request, User $user)
    {
        abort_unless($user->isSiswa(), 404);

        $validated = $request->validate([
            'kelas' => 'nullable|string|max:50',
        ]);

        $kelas = trim((string) ($validated['kelas'] ?? ''));
        $user->update(['kelas' => $kelas !== '' ? $kelas : null]);

        return back()->with('status', "Kelas untuk {$user->name} berhasil diperbarui.");
    }

    public function resetScores(Request $request, User $user)
    {
        abort_unless($user->isSiswa(), 404);

        $allowedTypes = array_merge(
            ['all', 'dragdrop', 'quiz', 'evaluasi'],
            Score::subbabTypes()
        );

        $validated = $request->validate([
            'type' => ['nullable', 'string', Rule::in($allowedTypes)],
        ]);

        $type = $validated['type'] ?? 'all';
        $query = Score::query()->where('user_id', $user->id);

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $deleted = $query->delete();
        $label = $type === 'all' ? 'seluruh aktivitas' : Score::labelForType($type);

        return back()->with('status', "Berhasil mereset {$deleted} riwayat skor ({$label}) milik {$user->name}.");
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $data = RekapService::buildDashboardData($filters);
        $filename = 'rekap-nilai-jaga-gambut-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new RekapExport($data), $filename);
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $data = RekapService::buildDashboardData($filters);
        $filename = 'rekap-nilai-jaga-gambut-' . now()->format('Y-m-d') . '.pdf';

        return Pdf::loadView('guru.rekap-pdf', array_merge($data, [
            'guru' => $request->user(),
            'printedAt' => now(),
        ]))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'search' => 'nullable|string|max:80',
            'kelas' => 'nullable|string|max:50',
            'status' => 'nullable|in:all,active,inactive,tuntas,belum_tuntas',
        ]);
    }
}
