@extends('layouts.app')
@section('title', 'Dashboard Guru - Jaga Gambut')

@section('content')
<section class="card-section">
  <div class="section-header">
    <h2>Dashboard Guru — {{ $guru->name }}</h2>
    <p>Ringkasan akun siswa dan rekap skor aktivitas belajar yang tersimpan di Jaga Gambut.</p>
  </div>
  <div class="facts-grid">
    <div class="fact-card">
      <div class="fact-num teal">{{ $studentCount }}</div>
      <h3>Jumlah Siswa</h3>
      <p>{{ $activeStudentsCount }} siswa sudah memiliki riwayat skor.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num amber">{{ $totalStoredScores }}</div>
      <h3>Total Skor Tersimpan</h3>
      <p>Jumlah seluruh entri percobaan kuis dan misi milik siswa.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num teal">{{ $totalAccumulatedPoints }}</div>
      <h3>Akumulasi Poin Tersimpan</h3>
      <p>Jumlah poin dari seluruh percobaan siswa yang tercatat di database.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num orange">{{ $students->avg('total') ? number_format($students->avg('total'), 1) : '0.0' }}</div>
      <h3>Rata-Rata Total Terbaik</h3>
      <p>Rata-rata gabungan skor terbaik seluruh siswa terdaftar.</p>
    </div>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Daftar Siswa &amp; Rekap Skor Terbaik</h2>
    <p>Skor terbaik tiap aktivitas pada skala 0–100 (Sub-Bab maks {{ $subbabCount * 100 }}).</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Siswa</th>
          <th>Email</th>
          <th>Misi</th>
          <th>Sub-Bab</th>
          <th>Evaluasi</th>
          <th>Kuis 3R</th>
          <th>Total Terbaik</th>
          <th>Percobaan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($students as $student)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $student['name'] }}</strong></td>
            <td>{{ $student['email'] }}</td>
            <td>{{ $student['dragdrop'] }}</td>
            <td>{{ $student['subbab'] }} <small style="color:var(--text-soft);">({{ $student['subbab_done'] }}/{{ $subbabCount }})</small></td>
            <td>{{ $student['evaluasi'] }}</td>
            <td>{{ $student['quiz'] }}</td>
            <td><strong>{{ $student['total'] }}</strong></td>
            <td>{{ $student['attempts'] }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="9" style="text-align:center;color:var(--text-soft);">Belum ada akun siswa yang terdaftar.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Riwayat Skor Siswa Terbaru</h2>
    <p>20 aktivitas skor terakhir yang dikirim oleh siswa.</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Nama Siswa</th>
          <th>Aktivitas</th>
          <th>Skor</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentScores as $score)
          <tr>
            <td>{{ $score->created_at?->format('d M Y H:i') }}</td>
            <td><strong>{{ $score->user?->name ?? '-' }}</strong></td>
            <td>{{ \App\Models\Score::labelForType($score->type) }}</td>
            <td>{{ $score->points }} / {{ $score->max_points }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" style="text-align:center;color:var(--text-soft);">Belum ada skor siswa yang tersimpan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
