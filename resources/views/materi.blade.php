@extends('layouts.app')
@section('title', 'Materi Belajar - Jaga Gambut')
@section('content')
<div class="page-intro">
  <span class="eyebrow">JALUR BELAJAR TERSTRUKTUR</span>
  <h1>Materi tentang gambut</h1>
  <p>Pelajari materi dari Sub-Bab 01 hingga 06 secara berurutan, coba simulasinya, kerjakan kuis setiap sub-bab, lalu tuntaskan Kuis Evaluasi Akhir.</p>
</div>

<section class="card-section materi-index">
  <div class="section-header">
    <h2>Daftar Sub-Bab Materi (01 – 06)</h2>
    <p>Setiap sub-bab dilengkapi penjelasan terstruktur, simulasi interaktif, dan kuis berwaktu.</p>
  </div>

  <div class="materi-index-grid">
    @foreach($materi as $m)
      @php $qCount = count($subbabQuizzes[$m['key']] ?? []); @endphp
      <a class="materi-index-card" href="{{ route('materi.detail', $m['key']) }}" data-quiz-key="subbab_{{ $m['key'] }}">
        <div class="materi-card-top">
          <span class="materi-index-number">SUB-BAB {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
          <span class="materi-card-status" data-status-badge>Belum dikerjakan</span>
        </div>
        <h2>{{ $m['title'] }}</h2>
        <p>{{ $m['intro'] }}</p>
        <div class="materi-card-meta">
          <span>{{ count($m['points']) }} Poin Materi • Simulasi • Kuis {{ $qCount }} Soal</span>
          <strong>Buka Materi →</strong>
        </div>
      </a>
    @endforeach
  </div>

  <div class="materi-eval-banner" data-quiz-key="evaluasi_akhir">
    <div class="materi-eval-copy">
      <span class="eyebrow">TAHAP AKHIR • GABUNGAN BAB 01 – 06</span>
      <h2>Kuis Evaluasi Akhir Materi Gambut</h2>
      <p>Uji penguasaanmu secara menyeluruh dengan {{ $evaluasiCount }} soal gabungan dari seluruh sub-bab awal sampai akhir, lengkap dengan pengatur waktu 20 detik per soal.</p>
      <div class="materi-eval-status-row">
        <span class="materi-card-status" data-status-badge>Belum dikerjakan</span>
      </div>
    </div>
    <a class="primary-button" href="{{ route('materi.evaluasi') }}">Mulai Kuis Evaluasi →</a>
  </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-quiz-key]').forEach((card) => {
    const key = card.getAttribute('data-quiz-key');
    const badge = card.querySelector('[data-status-badge]');
    if (!key || !badge) return;
    try {
      const raw = localStorage.getItem(`gambut_quiz_${key}`);
      if (!raw) return;
      const data = JSON.parse(raw);
      if (typeof data.percent === 'number') {
        badge.textContent = `Nilai Terbaik: ${data.percent}%`;
        badge.classList.add('is-done');
      }
    } catch (e) {}
  });
});
</script>
@endpush
