<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $email = trim((string) config('gambut.guru.email', ''));
        $password = (string) config('gambut.guru.password', '');
        $name = trim((string) config('gambut.guru.name', 'Guru Jaga Gambut'));

        if ($email === '' || $password === '') {
            throw new RuntimeException(
                'GURU_EMAIL dan GURU_PASSWORD wajib diisi di file .env sebelum menjalankan GuruSeeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? $name : 'Guru Jaga Gambut',
                'password' => Hash::make($password),
                'role' => User::ROLE_GURU,
            ]
        );
    }
}
