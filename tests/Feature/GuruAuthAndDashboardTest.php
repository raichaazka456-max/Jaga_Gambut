<?php

namespace Tests\Feature;

use App\Models\QuizQuestion;
use App\Models\Score;
use App\Models\User;
use Database\Seeders\AdminSeeder;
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

    public function test_registration_saves_optional_kelas_with_siswa_role(): void
    {
        $this->post('/register', [
            'name' => 'Eka Pelajar',
            'email' => 'eka@example.com',
            'kelas' => 'VIII-B',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'eka@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_SISWA, $user->role);
        $this->assertSame('VIII-B', $user->kelas);
    }

    public function test_guru_dashboard_filters_by_search_kelas_and_kkm_status(): void
    {
        $guru = User::factory()->guru()->create();
        $tuntas = User::factory()->create(['name' => 'Alya Tuntas', 'kelas' => 'VII-A', 'role' => User::ROLE_SISWA]);
        $belumTuntas = User::factory()->create(['name' => 'Bima Remedial', 'kelas' => 'VII-B', 'role' => User::ROLE_SISWA]);
        $kosong = User::factory()->create(['name' => 'Cici Kosong', 'kelas' => 'VII-A', 'role' => User::ROLE_SISWA]);

        Score::create(['user_id' => $tuntas->id, 'type' => 'quiz', 'points' => 90, 'max_points' => 100]);
        Score::create(['user_id' => $belumTuntas->id, 'type' => 'quiz', 'points' => 40, 'max_points' => 100]);

        $this->actingAs($guru)
            ->get(route('guru.dashboard', ['kelas' => 'VII-A']))
            ->assertOk()
            ->assertSee('Alya Tuntas')
            ->assertSee('Cici Kosong')
            ->assertDontSee('Bima Remedial');

        $this->actingAs($guru)
            ->get(route('guru.dashboard', ['status' => 'tuntas']))
            ->assertOk()
            ->assertSee('Alya Tuntas')
            ->assertDontSee('Bima Remedial')
            ->assertDontSee('Cici Kosong');

        $this->actingAs($guru)
            ->get(route('guru.dashboard', ['status' => 'belum_tuntas']))
            ->assertOk()
            ->assertSee('Bima Remedial')
            ->assertDontSee('Alya Tuntas');

        $this->actingAs($guru)
            ->get(route('guru.dashboard', ['search' => 'Cici']))
            ->assertOk()
            ->assertSee('Cici Kosong')
            ->assertDontSee('Alya Tuntas');
    }

    public function test_guru_can_view_student_detail_update_kelas_and_reset_scores(): void
    {
        $guru = User::factory()->guru()->create();
        $siswa = User::factory()->create(['name' => 'Dina Siswa', 'kelas' => 'VII-A', 'role' => User::ROLE_SISWA]);

        Score::create(['user_id' => $siswa->id, 'type' => 'subbab_gambut', 'points' => 80, 'max_points' => 100]);
        Score::create(['user_id' => $siswa->id, 'type' => 'quiz', 'points' => 60, 'max_points' => 100]);

        $this->actingAs($guru)
            ->get(route('guru.siswa.show', $siswa))
            ->assertOk()
            ->assertSee('Dina Siswa')
            ->assertSee('Bab 1: Apa Itu Gambut?')
            ->assertSee('80 / 100')
            ->assertSee('60 / 100');

        
        $this->actingAs($guru)
            ->get(route('guru.siswa.show', $guru))
            ->assertNotFound();

        // Update kelas
        $this->actingAs($guru)
            ->patch(route('guru.siswa.kelas', $siswa), ['kelas' => 'VIII-C'])
            ->assertRedirect();
        $this->assertSame('VIII-C', $siswa->fresh()->kelas);

       
        $this->actingAs($guru)
            ->post(route('guru.siswa.reset', $siswa), ['type' => 'quiz'])
            ->assertRedirect();
        $this->assertSame(0, Score::where('user_id', $siswa->id)->where('type', 'quiz')->count());
        $this->assertSame(1, Score::where('user_id', $siswa->id)->where('type', 'subbab_gambut')->count());

        
        $this->actingAs($guru)
            ->post(route('guru.siswa.reset', $siswa), ['type' => 'all'])
            ->assertRedirect();
        $this->assertSame(0, Score::where('user_id', $siswa->id)->count());

        
        $this->actingAs($siswa)
            ->patch(route('guru.siswa.kelas', $siswa), ['kelas' => 'IX-Z'])
            ->assertForbidden();
        $this->actingAs($siswa)
            ->post(route('guru.siswa.reset', $siswa), ['type' => 'all'])
            ->assertForbidden();
    }

    public function test_guru_can_export_excel_and_pdf_while_siswa_is_forbidden(): void
    {
        $guru = User::factory()->guru()->create();
        $siswa = User::factory()->create(['name' => 'Farhan Siswa', 'kelas' => 'VII-A', 'role' => User::ROLE_SISWA]);
        Score::create(['user_id' => $siswa->id, 'type' => 'quiz', 'points' => 95, 'max_points' => 100]);

        $excelResponse = $this->actingAs($guru)->get(route('guru.export.excel'));
        $excelResponse->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $excelResponse->headers->get('content-disposition'));

        $pdfResponse = $this->actingAs($guru)->get(route('guru.export.pdf'));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('.pdf', (string) $pdfResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        $this->actingAs($siswa)->get(route('guru.export.excel'))->assertForbidden();
        $this->actingAs($siswa)->get(route('guru.export.pdf'))->assertForbidden();
    }

    public function test_guru_can_manage_quiz_questions_and_reset_to_default(): void
    {
        $guru = User::factory()->guru()->create();
        $siswa = User::factory()->create(['role' => User::ROLE_SISWA]);

        $this->actingAs($siswa)->get(route('guru.soal.index'))->assertForbidden();

        $this->actingAs($guru)
            ->get(route('guru.soal.index', ['scope' => 'subbab_gambut']))
            ->assertOk()
            ->assertSee('Soal Bawaan (Default)');

       
        $this->actingAs($guru)
            ->post(route('guru.soal.store', 'subbab_gambut'), [
                'question' => 'Pertanyaan Kustom Gambut Baru?',
                'options' => ['Opsi A', 'Opsi B', 'Opsi C', 'Opsi D'],
                'answer' => 2,
                'explanation' => 'Karena Opsi C tepat.',
            ])
            ->assertRedirect(route('guru.soal.index', ['scope' => 'subbab_gambut']));

        $this->assertSame(6, QuizQuestion::where('scope', 'subbab_gambut')->count());
        $created = QuizQuestion::where('question', 'Pertanyaan Kustom Gambut Baru?')->firstOrFail();

       
        $this->actingAs($guru)
            ->put(route('guru.soal.update', $created), [
                'question' => 'Pertanyaan Kustom Gambut Revisi?',
                'options' => ['Opsi A', 'Opsi B', 'Opsi C', 'Opsi D'],
                'answer' => 1,
                'explanation' => 'Revisi penjelasan.',
            ])
            ->assertRedirect(route('guru.soal.index', ['scope' => 'subbab_gambut']));

        $this->get(route('materi.detail', 'gambut'))
            ->assertOk()
            ->assertSee('Pertanyaan Kustom Gambut Revisi?');

       
        $gambutAnswers = array_column(config('gambut.subbab_quizzes.gambut'), 'answer');
        $gambutAnswers[] = 1;
        $this->actingAs($siswa)
            ->postJson(route('score.store'), [
                'type' => 'subbab_gambut',
                'answers' => $gambutAnswers,
            ])
            ->assertOk()
            ->assertJson(['ok' => true, 'points' => 100, 'max' => 100]);

        
        $this->actingAs($guru)
            ->delete(route('guru.soal.destroy', $created))
            ->assertRedirect(route('guru.soal.index', ['scope' => 'subbab_gambut']));

        $this->assertSame(5, QuizQuestion::where('scope', 'subbab_gambut')->count());

        
        $this->actingAs($guru)
            ->post(route('guru.soal.reset', 'subbab_gambut'))
            ->assertRedirect(route('guru.soal.index', ['scope' => 'subbab_gambut']));

        $this->assertSame(0, QuizQuestion::where('scope', 'subbab_gambut')->count());
    }

    public function test_admin_seeder_creates_single_permanent_admin_account_without_duplicates(): void
    {
        config([
            'gambut.admin.name' => 'Admin Permanen',
            'gambut.admin.email' => 'admin.permanen@jagagambut',
            'gambut.admin.password' => 'RahasiaAdmin99!',
        ]);

        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $matches = User::where('email', 'admin.permanen@jagagambut')->get();

        $this->assertCount(1, $matches);
        $admin = $matches->first();
        $this->assertSame('Admin Permanen', $admin->name);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('RahasiaAdmin99!', $admin->password));
    }

    public function test_admin_manages_guru_accounts_while_guru_and_siswa_are_isolated(): void
    {
        config([
            'captcha.disable' => true,
            'gambut.guru.email' => 'utama@jagagambut',
        ]);

        $admin = User::factory()->admin()->create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@jagagambut',
            'password' => Hash::make('AdminPass123!'),
        ]);
        $primaryGuru = User::factory()->guru()->create([
            'name' => 'Guru Utama',
            'email' => 'utama@jagagambut',
        ]);
        $siswa = User::factory()->create(['role' => User::ROLE_SISWA]);

       
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs($siswa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($primaryGuru)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($primaryGuru)->post(route('admin.guru.store'), [
            'name' => 'Unauthorized',
            'email' => 'unauth@jagagambut',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertForbidden();

       
        $this->actingAs($admin)->get(route('guru.dashboard'))->assertForbidden();

        
        $this->actingAs($primaryGuru)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola Akun Guru');

        // Log out before testing guest login as admin
        $this->actingAs($primaryGuru)->post(route('logout'));

        // Admin logs in and is redirected to /admin/dashboard
        $this->post('/login', [
            'email' => 'admin@jagagambut',
            'password' => 'AdminPass123!',
            'captcha' => 'dummy',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin — Admin Sekolah')
            ->assertSee('utama@jagagambut');

        // Admin creates a new guru account
        $this->actingAs($admin)
            ->post(route('admin.guru.store'), [
                'name' => 'Guru Baru',
                'email' => 'gurubaru@jagagambut',
                'password' => 'PasswordGuru88!',
                'password_confirmation' => 'PasswordGuru88!',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $newGuru = User::where('email', 'gurubaru@jagagambut')->first();
        $this->assertNotNull($newGuru);
        $this->assertSame(User::ROLE_GURU, $newGuru->role);
        $this->assertTrue(Hash::check('PasswordGuru88!', $newGuru->password));

        // Admin cannot delete permanent .env guru or a siswa via admin.guru.destroy
        $this->actingAs($admin)
            ->delete(route('admin.guru.destroy', $primaryGuru))
            ->assertSessionHasErrors('akun');
        $this->assertDatabaseHas('users', ['id' => $primaryGuru->id]);

        $this->actingAs($admin)
            ->delete(route('admin.guru.destroy', $siswa))
            ->assertNotFound();

        // Newly created guru can log in and reach /guru/dashboard
        $this->actingAs($admin)->post(route('logout'));
        $this->post('/login', [
            'email' => 'gurubaru@jagagambut',
            'password' => 'PasswordGuru88!',
            'captcha' => 'dummy',
        ])->assertRedirect(route('guru.dashboard'));

        // Admin can delete secondary guru
        $this->actingAs($admin)
            ->delete(route('admin.guru.destroy', $newGuru))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('users', ['id' => $newGuru->id]);
    }
}
