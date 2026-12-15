<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $gurus = User::query()
            ->where('role', User::ROLE_GURU)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'created_at']);

        return view('admin.dashboard', [
            'admin' => $request->user(),
            'gurus' => $gurus,
            'guruCount' => $gurus->count(),
            'siswaCount' => User::query()->where('role', User::ROLE_SISWA)->count(),
            'scoreCount' => Score::query()->count(),
            'primaryGuruEmail' => (string) config('gambut.guru.email', ''),
        ]);
    }

    public function storeGuru(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|email|max:120|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $guru = User::create([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_GURU,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Akun guru {$guru->name} ({$guru->email}) berhasil dibuat.");
    }

    public function destroyGuru(User $user)
    {
        abort_unless($user->isGuru(), 404);

        $primaryEmail = trim((string) config('gambut.guru.email', ''));
        if ($primaryEmail !== '' && strcasecmp($user->email, $primaryEmail) === 0) {
            return redirect()
                ->route('admin.dashboard')
                ->withErrors(['akun' => 'Akun guru utama dari konfigurasi .env bersifat permanen dan tidak dapat dihapus.']);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Akun guru {$name} berhasil dihapus.");
    }
}
