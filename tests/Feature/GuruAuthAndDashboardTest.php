<?php

namespace Tests\Feature;

use App\Models\Score;
use App\Models\User;
use Database\Seeders\GuruSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GuruAuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_can_login_and_view_student_dashboard(): void
    {
        config(['captcha.disable' => true]);

        $siswa = User::factory()->create([
            'name' => 'Budi Siswa',
            'email' => 'budi@example.com',
            'password' => Hash::make('rahasia123'),
            'role' => User::ROLE_SISWA,
        ]);

        $response = $this->post('/login', [
            'email' => $siswa->email,
            'password' => 'rahasia123',
            'captcha' => 'dummy',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($siswa);

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk()
            ->assertSee('Dashboard Budi Siswa')
            ->assertSee('Dashboard Saya')
            ->assertDontSee('Dashboard Guru');
    }

    public function test_guru_can_login_and_is_redirected_to_guru_dashboard(): void
    {
        config(['captcha.disable' => true]);

        $guru = User::factory()->guru()->create([
            'name' => 'Ibu Sari',
            'email' => 'sari@jagagambut.test',
            'password' => Hash::make('sandiguru123'),
        ]);

        $response = $this->post('/login', [
            'email' => $guru->email,
            'password' => 'sandiguru123',
            'captcha' => 'dummy',
        ]);

        $response->assertRedirect(route('guru.dashboard'));
        $this->assertAuthenticatedAs($guru);

        $dashboard = $this->get(route('guru.dashboard'));
        $dashboard->assertOk()
            ->assertSee('Dashboard Guru — Ibu Sari')
            ->assertSee('Dashboard Guru')
            ->assertSee('Jumlah Siswa')
            ->assertSee('Total Skor Tersimpan');
    }

    public function test_login_still_requires_captcha(): void
    {
        $siswa = User::factory()->create([
            'email' => 'budi@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->post('/login', [
            'email' => $siswa->email,
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('captcha');
        $this->assertGuest();
    }

    public function test_siswa_cannot_access_guru_dashboard_and_receives_403(): void
    {
        $siswa = User::factory()->create(['role' => User::ROLE_SISWA]);

        $this->actingAs($siswa)
            ->get(route('guru.dashboard'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_guru_dashboard_and_siswa_login_does_not_hit_403(): void
    {
        config(['captcha.disable' => true]);

        $this->get(route('guru.dashboard'))
            ->assertRedirect(route('login'));

        $siswa = User::factory()->create([
            'email' => 'siswa.intended@example.com',
            'password' => Hash::make('rahasia123'),
            'role' => User::ROLE_SISWA,
        ]);

        $this->post('/login', [
            'email' => $siswa->email,
            'password' => 'rahasia123',
            'captcha' => 'dummy',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_public_registration_always_assigns_siswa_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_GURU,
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'siswabaru@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_SISWA, $user->role);
        $this->assertTrue($user->isSiswa());
        $this->assertFalse($user->isGuru());
    }

    public function test_guru_seeder_creates_single_permanent_guru_account_without_duplicates(): void
    {
        config([
            'gambut.guru.name' => 'Guru Permanen',
            'gambut.guru.email' => 'guru.permanen@jagagambut.test',
            'gambut.guru.password' => 'RahasiaGuru99!',
        ]);

        $this->seed(GuruSeeder::class);
        $this->seed(GuruSeeder::class);

        $matches = User::where('email', 'guru.permanen@jagagambut.test')->get();

        $this->assertCount(1, $matches);
        $guru = $matches->first();
        $this->assertSame('Guru Permanen', $guru->name);
        $this->assertSame(User::ROLE_GURU, $guru->role);
        $this->assertNotSame('RahasiaGuru99!', $guru->password);
        $this->assertTrue(Hash::check('RahasiaGuru99!', $guru->password));
    }

    public function test_guru_dashboard_displays_real_students_and_scores(): void
    {
        $guru = User::factory()->guru()->create(['name' => 'Pak Ahmad']);
        $siswaAktif = User::factory()->create([
            'name' => 'Citra Aktif',
            'email' => 'citra@example.com',
            'role' => User::ROLE_SISWA,
        ]);
        $siswaBaru = User::factory()->create([
            'name' => 'Dani Baru',
            'email' => 'dani@example.com',
            'role' => User::ROLE_SISWA,
        ]);

        Score::create([
            'user_id' => $siswaAktif->id,
            'type' => 'quiz',
            'points' => 85,
            'max_points' => 100,
        ]);
        Score::create([
            'user_id' => $siswaAktif->id,
            'type' => 'dragdrop',
            'points' => 90,
            'max_points' => 100,
        ]);

        $response = $this->actingAs($guru)->get(route('guru.dashboard'));

        $response->assertOk()
            ->assertSee('Dashboard Guru — Pak Ahmad')
            ->assertSee('Citra Aktif')
            ->assertSee('citra@example.com')
            ->assertSee('Dani Baru')
            ->assertSee('dani@example.com')
            ->assertSee('Kuis Aksi 3R')
            ->assertSee('Misi Drag &amp; Drop', false)
            ->assertSee('175')
            ->assertDontSee($guru->password);
    }

    public function test_logout_works_for_guru(): void
    {
        $guru = User::factory()->guru()->create();

        $this->actingAs($guru)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
