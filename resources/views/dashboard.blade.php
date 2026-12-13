@extends('layouts.app')
@section('title', 'Dashboard - Jaga Gambut')

@section('content')
<section class="card-section">
  <div class="section-header">
    <h2>Dashboard {{ auth()->user()->name }}</h2>
    <p>Ringkasan progres belajarmu di Jaga Gambut (skala skor 0 – 100 per aktivitas).</p>
  </div>
  <div class="facts-grid">
    <div class="fact-card"><div class="fact-num teal">{{ $dragdrop }} / {{ $maxDrag }}</div><h3>Skor Terbaik Drag &amp; Drop</h3><p>Selesaikan semua kartu tanpa salah zona untuk skor 100.</p></div>
    <div class="fact-card"><div class="fact-num amber">{{ $quiz }} / {{ $maxQuiz }}</div><h3>Skor Terbaik Kuis 3R</h3><p>Nilai dihitung berdasarkan persentase benar (maks 100).</p></div>
    <div class="fact-card"><div class="fact-num teal">{{ $subbab }} / {{ $subbabCount * 100 }}</div><h3>Total Kuis Sub-Bab</h3><p>{{ $subbabDone }} dari {{ $subbabCount }} sub-bab sudah dikerjakan (maks 100/bab).</p></div>
    <div class="fact-card"><div class="fact-num amber">{{ $evaluasi }} / 100</div><h3>Kuis Evaluasi Akhir</h3><p>Nilai terbaik dari gabungan materi Bab 1–6.</p></div>
    <div class="fact-card"><div class="fact-num orange">{{ $rank ? '#'.$rank : '-' }}</div><h3>Peringkat</h3><p>{{ $rank ? "Dari {$players} pemain di leaderboard." : 'Mainkan misi atau kuis untuk masuk peringkat.' }}</p></div>
    <div class="fact-card"><div class="fact-num teal">{{ $plays }}</div><h3>Total Percobaan</h3><p>Jumlah misi dan kuis yang sudah kamu selesaikan.</p></div>
    <a class="fact-card achievement-stat-card" href="{{ route('achievements.index') }}">
      <div class="fact-num teal">{{ $achievements['earnedCount'] }} / {{ $achievements['totalCount'] }}</div>
      <h3>Pencapaian</h3>
      <p>Badge yang sudah berhasil kamu buka.</p>
      <span class="achievement-card-link">Lihat semua pencapaian →</span>
    </a>
  </div>
</section>

<section class="card-section dashboard-achievements">
  <div class="section-header achievement-section-heading">
    <div>
      <h2>Pencapaian &amp; Lencana</h2>
      <p>Kumpulkan lencana dari aktivitas belajarmu.</p>
    </div>
    <a class="btn-link" href="{{ route('achievements.index') }}">Lihat Semua</a>
  </div>
  <div class="achievement-preview-grid">
    @foreach($achievements['items'] as $achievement)
      @if($loop->iteration <= 4)
        <div class="achievement-preview {{ $achievement['earned'] ? 'is-earned' : 'is-locked' }}">
          <span class="achievement-icon">{{ $achievement['earned'] ? $achievement['icon'] : '🔒' }}</span>
          <span class="achievement-preview-name">{{ $achievement['name'] }}</span>
          <small>{{ $achievement['earned'] ? '✓ Didapatkan' : 'Terkunci' }}</small>
        </div>
      @endif
    @endforeach
  </div>
</section>

<section class="card-section">
  <div class="section-header"><h2>Riwayat Terakhir</h2><p>10 percobaan terbaru.</p></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Waktu</th><th>Aktivitas</th><th>Skor</th></tr></thead>
      <tbody>
        @forelse($history as $h)
          <tr><td>{{ $h->created_at->format('d M Y H:i') }}</td><td>{{ \App\Models\Score::labelForType($h->type) }}</td><td>{{ $h->points }} / {{ $h->max_points }}</td></tr>
        @empty
          <tr><td colspan="3" style="text-align:center;color:var(--text-soft);">Belum ada riwayat.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:1.2rem;display:flex;gap:.8rem;flex-wrap:wrap;">
    <a class="btn-link" href="{{ route('materi') }}">Buka Materi</a>
    <a class="btn-link" href="{{ route('misi') }}">Main Misi</a>
    <a class="btn-link" href="{{ route('kuis') }}">Kerjakan Kuis 3R</a>
  </div>
</section>
@endsection
