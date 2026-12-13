@extends('layouts.app')

@section('title', 'Kuis Evaluasi Akhir - Jaga Gambut')

@section('content')
@include('partials.materi-stepper', [
  'allMateri' => $allMateri,
  'activeKey' => 'evaluasi',
  'progressPill' => 'Evaluasi Akhir • Bab 01–06',
])

<div class="page-intro materi-detail-intro">
  <span class="eyebrow">EVALUASI AKHIR • GABUNGAN MATERI</span>
  <h1>Kuis Evaluasi Akhir (Bab 1 – 6)</h1>
  <p>Uji pemahaman menyeluruh dari seluruh sub-bab materi gambut: mulai dari pengertian dasar gambut, hidrologi &amp; TMA, penyebab karhutla, dampak &amp; ISPU, regulasi, hingga peran masyarakat.</p>
</div>

<section class="card-section evaluasi-coverage">
  <div class="section-header" style="margin-bottom: 1rem;">
    <h2>Cakupan Materi Evaluasi</h2>
    <p>Soal evaluasi menggabungkan materi dari seluruh sub-bab berikut. Klik sub-bab jika ingin mengulang bacaannya terlebih dahulu.</p>
  </div>
  <div class="evaluasi-topics-grid">
    @foreach($allMateri as $index => $item)
      <a href="{{ route('materi.detail', $item['key']) }}" class="evaluasi-topic-chip">
        <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
        <strong>{{ $item['title'] }}</strong>
      </a>
    @endforeach
  </div>
</section>

@include('partials.quiz', [
  'quizTitle' => 'Kuis Evaluasi Gabungan Bab 01 – 06',
  'quizDesc' => 'Terdapat 12 soal gabungan dari Bab 1 sampai Bab 6 dengan waktu 20 detik per soal.',
  'showQuizStatusBadge' => true,
])

<div class="lesson-next">
  <div>
    <span class="eyebrow">TANTANGAN BERIKUTNYA</span>
    <h2>Coba Kuis Aksi 3R &amp; Misi untuk Masuk Leaderboard</h2>
  </div>
  <div class="lesson-next-actions">
    <a class="btn-next-secondary" href="{{ route('materi') }}">← Daftar Materi</a>
    <a class="primary-button" href="{{ route('kuis') }}">Kuis Aksi 3R</a>
  </div>
</div>
@endsection

@push('scripts')
<script>
  window.GAMBUT = {
    quiz: @json($evaluasiQuiz),
    quizMeta: {
      mode: 'evaluasi',
      scoreType: 'evaluasi',
      storageKey: 'evaluasi_akhir',
      timePerQuestion: 20,
      startIcon: '🎓',
      startTitle: 'Siap Mengikuti Kuis Evaluasi Akhir?',
      startDesc: 'Kuis ini menggabungkan soal dari Bab 1 (Apa Itu Gambut?) hingga Bab 6 (Peran Masyarakat). Skor maksimal 100 dan masuk ke leaderboard.',
      startButtonText: 'Mulai Kuis Evaluasi',
      resultTitle: 'Kuis Evaluasi Akhir selesai!',
      perfectAchievement: 'Juara Evaluasi Materi Gambut (Bab 1–6)!',
      saveToServer: true,
      nextAction: {
        label: 'Lanjut ke Kuis Aksi 3R (Leaderboard) →',
        url: @json(route('kuis')),
      },
    }
  };
</script>
<script src="{{ asset('js/quiz.js') }}"></script>
@endpush
