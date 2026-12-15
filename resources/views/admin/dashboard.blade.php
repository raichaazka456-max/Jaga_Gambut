@extends('layouts.app')
@section('title', 'Dashboard Admin - Jaga Gambut')

@section('content')
@if(session('status'))
  <div class="guru-alert">{{ session('status') }}</div>
@endif
@if($errors->any())
  <div class="guru-alert is-error">{{ $errors->first() }}</div>
@endif

<section class="card-section">
  <div class="section-header">
    <h2>Dashboard Admin — {{ $admin->name }}</h2>
    <p>Kelola akun guru secara terpusat tanpa memberi akses manajemen akun kepada pengguna lain.</p>
  </div>

  <div class="facts-grid">
    <div class="fact-card">
      <div class="fact-num teal">{{ $guruCount }}</div>
      <h3>Jumlah Akun Guru</h3>
      <p>Akun pendidik yang aktif mengelola kelas dan soal.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num amber">{{ $siswaCount }}</div>
      <h3>Jumlah Akun Siswa</h3>
      <p>Siswa terdaftar di Jaga Gambut.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num teal">{{ $scoreCount }}</div>
      <h3>Total Skor Tersimpan</h3>
      <p>Jumlah seluruh riwayat percobaan kuis dan misi.</p>
    </div>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Tambah Akun Guru Baru</h2>
    <p>Akun yang dibuat di sini otomatis memiliki role <strong>guru</strong> dan dapat langsung masuk ke Dashboard Guru.</p>
  </div>

  <form method="POST" action="{{ route('admin.guru.store') }}" style="display:grid;gap:12px;max-width:680px;">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <label class="guru-field">
        Nama Lengkap Guru
        <input class="guru-input" type="text" name="name" value="{{ old('name') }}" required maxlength="60" placeholder="Contoh: Ibu Siti Rahmawati">
      </label>
      <label class="guru-field">
        Email Login Guru
        <input class="guru-input" type="email" name="email" value="{{ old('email') }}" required maxlength="120" placeholder="Contoh: siti@jagagambut">
      </label>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <label class="guru-field">
        Kata Sandi (min. 8 karakter)
        <input class="guru-input" type="password" name="password" required minlength="8" autocomplete="new-password">
      </label>
      <label class="guru-field">
        Ulangi Kata Sandi
        <input class="guru-input" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
      </label>
    </div>
    <div>
      <button type="submit" class="guru-btn guru-btn-accent">Buat Akun Guru</button>
    </div>
  </form>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Daftar Akun Guru ({{ $guruCount }})</h2>
    <p>Akun guru utama dari <code>.env</code> bersifat permanen dan tidak dapat dihapus dari panel ini.</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Status</th>
          <th>Dibuat Pada</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($gurus as $guru)
          @php
            $isPrimary = $primaryGuruEmail !== '' && strcasecmp($guru->email, $primaryGuruEmail) === 0;
          @endphp
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $guru->name }}</strong></td>
            <td>{{ $guru->email }}</td>
            <td>
              @if($isPrimary)
                <span class="guru-badge guru-badge-safe">Guru Permanen (.env)</span>
              @else
                <span class="guru-badge guru-badge-muted">Guru</span>
              @endif
            </td>
            <td>{{ $guru->created_at?->format('d M Y H:i') }}</td>
            <td>
              @if(!$isPrimary)
                <form method="POST" action="{{ route('admin.guru.destroy', $guru) }}" onsubmit="return confirm('Yakin ingin menghapus akun guru {{ $guru->name }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="guru-btn guru-btn-danger guru-btn-sm">Hapus</button>
                </form>
              @else
                <span style="font-size:12px;color:var(--text-soft);">Dilindungi</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center;color:var(--text-soft);">Belum ada akun guru.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
