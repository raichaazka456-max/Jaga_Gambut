@extends('layouts.app')
@section('title', 'Detail Siswa - ' . $student->name)

@section('content')
<div class="achievement-breadcrumb">
  <a href="{{ route('guru.dashboard') }}">Dashboard Guru</a>
  <span>›</span>
  <span>Detail Siswa</span>
</div>

@if(session('status'))
  <div class="guru-alert">{{ session('status') }}</div>
@endif
@if($errors->any())
  <div class="guru-alert is-error">{{ $errors->first() }}</div>
@endif

<section class="card-section">
  <div class="guru-header-row">
    <div class="section-header">
      <h2>{{ $student->name }}</h2>
      <p>{{ $student->email }} &bull; Kelas: <strong>{{ $student->kelas ?: 'Belum diatur' }}</strong></p>
    </div>
    <div class="guru-actions">
      <a class="guru-btn guru-btn-outline" href="{{ route('guru.dashboard') }}">← Kembali ke Dashboard</a>
    </div>
  </div>

  <div class="facts-grid">
    <div class="fact-card">
      <div class="fact-num teal">{{ $totalBest }}</div>
      <h3>Total Skor Terbaik</h3>
      <p>Gabungan skor terbaik dari semua aktivitas.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num amber">{{ $averageBest }}</div>
      <h3>Rata-Rata Aktivitas</h3>
      <p>KKM {{ $kkm }} &bull;
        @if($kkmStatus === 'tuntas')
          <span class="guru-badge guru-badge-safe">Tuntas</span>
        @elseif($kkmStatus === 'belum_tuntas')
          <span class="guru-badge guru-badge-danger">Belum Tuntas</span>
        @else
          <span class="guru-badge guru-badge-muted">Belum Mengerjakan</span>
        @endif
      </p>
    </div>
    <div class="fact-card">
      <div class="fact-num teal">{{ $totalAttempts }}</div>
      <h3>Total Percobaan</h3>
      <p>Jumlah seluruh pengerjaan yang tersimpan.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num orange">{{ $achievements['earnedCount'] }} / {{ $achievements['totalCount'] }}</div>
      <h3>Lencana Terbuka</h3>
      <p>Pencapaian yang diraih siswa.</p>
    </div>
  </div>
</section>

<section class="card-section">
  <div class="guru-header-row">
    <div class="section-header">
      <h2>Pengaturan Kelas &amp; Reset Skor</h2>
      <p>Perbarui kelas siswa atau reset riwayat skor bila siswa perlu mengulang penilaian.</p>
    </div>
  </div>

  <div class="guru-filter-form" style="grid-template-columns:1fr 1fr;margin-bottom:0;">
    <form method="POST" action="{{ route('guru.siswa.kelas', $student) }}" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;">
      @csrf
      @method('PATCH')
      <label class="guru-field" style="flex:1;min-width:180px;">
        Kelas / Rombel
        <input class="guru-input" type="text" name="kelas" value="{{ old('kelas', $student->kelas) }}" placeholder="Contoh: VII-A" maxlength="50">
      </label>
      <button type="submit" class="guru-btn guru-btn-primary">Simpan Kelas</button>
    </form>

    <form method="POST" action="{{ route('guru.siswa.reset', $student) }}" onsubmit="return confirm('Yakin ingin menghapus riwayat skor siswa ini? Tindakan ini tidak dapat dibatalkan.');" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;">
      @csrf
      <label class="guru-field" style="flex:1;min-width:180px;">
        Reset Riwayat Skor
        <select class="guru-select" name="type">
          <option value="all">Semua Aktivitas</option>
          @foreach($activityRows as $row)
            <option value="{{ $row['type'] }}">{{ $row['label'] }}</option>
          @endforeach
        </select>
      </label>
      <button type="submit" class="guru-btn guru-btn-danger">Reset Skor</button>
    </form>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Rincian Nilai per Aktivitas &amp; Sub-Bab (Bab 1–6)</h2>
    <p>Skor terbaik pada skala 0–100 untuk setiap sub-bab dan aktivitas.</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Aktivitas / Sub-Bab</th>
          <th>Skor Terbaik</th>
          <th>Percobaan</th>
          <th>Status KKM ({{ $kkm }})</th>
          <th>Terakhir Dikerjakan</th>
        </tr>
      </thead>
      <tbody>
        @foreach($activityRows as $row)
          <tr>
            <td><strong>{{ $row['label'] }}</strong></td>
            <td>{{ $row['best'] }} / 100</td>
            <td>{{ $row['attempts'] }}</td>
            <td>
              @if($row['status'] === 'tuntas')
                <span class="guru-badge guru-badge-safe">Tuntas</span>
              @elseif($row['status'] === 'belum_tuntas')
                <span class="guru-badge guru-badge-danger">Belum Tuntas</span>
              @else
                <span class="guru-badge guru-badge-muted">Belum Dikerjakan</span>
              @endif
            </td>
            <td>{{ $row['last_played_at'] ? $row['last_played_at']->format('d M Y H:i') : '-' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Pencapaian Siswa</h2>
    <p>Daftar lencana yang telah dibuka dan yang masih terkunci.</p>
  </div>
  <div class="achievement-preview-grid">
    @foreach($achievements['items'] as $achievement)
      <div class="achievement-preview {{ $achievement['earned'] ? 'is-earned' : 'is-locked' }}">
        <span class="achievement-icon">{{ $achievement['earned'] ? $achievement['icon'] : '🔒' }}</span>
        <span class="achievement-preview-name">{{ $achievement['name'] }}</span>
        <small>{{ $achievement['earned'] ? '✓ Didapatkan' : 'Terkunci' }}</small>
      </div>
    @endforeach
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Riwayat Percobaan Siswa</h2>
    <p>50 percobaan terakhir oleh {{ $student->name }}.</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Aktivitas</th>
          <th>Skor</th>
        </tr>
      </thead>
      <tbody>
        @forelse($history as $h)
          <tr>
            <td>{{ $h->created_at?->format('d M Y H:i') }}</td>
            <td>{{ \App\Models\Score::labelForType($h->type) }}</td>
            <td>{{ $h->points }} / {{ $h->max_points }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="3" style="text-align:center;color:var(--text-soft);">Siswa ini belum memiliki riwayat skor.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
