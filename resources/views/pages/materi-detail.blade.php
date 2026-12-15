@extends('layouts.app')

@section('title', $materiItem['title'] . ' - Jaga Gambut')

@section('content')
@include('partials.materi-stepper', [
  'allMateri' => $allMateri,
  'activeKey' => $materiItem['key'],
  'progressPill' => 'Sub-Bab ' . str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) . ' / ' . str_pad(count($allMateri), 2, '0', STR_PAD_LEFT),
])

<div class="page-intro materi-detail-intro">
  <span class="eyebrow">MATERI {{ str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) }} • JALUR BELAJAR</span>
  <h1>{{ $materiItem['title'] }}</h1>
  <p>{{ $materiItem['intro'] }}</p>
</div>

<section class="card-section lesson-content-full">
  <div class="section-header">
    <h2>Penjelasan Materi</h2>
    <p>Pelajari tiga konsep kunci di bawah ini secara berurutan sebelum mencoba simulasi dan kuis sub-bab.</p>
  </div>

  @if(!empty($materiItem['image']))
    <figure class="materi-hero-figure">
      <img src="{{ asset($materiItem['image']) }}" alt="{{ $materiItem['image_alt'] ?? $materiItem['title'] }}">
      @if(!empty($materiItem['image_caption']))
        <figcaption>{{ $materiItem['image_caption'] }}</figcaption>
      @endif
    </figure>
  @endif

  <div class="lesson-points">
    @foreach($materiItem['points'] as $point)
      <article class="lesson-point">
        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <div>
          <h3>{{ $point[0] }}</h3>
          <p>{{ $point[1] }}</p>
        </div>
      </article>
    @endforeach
  </div>

  <div class="materi-learning-tip">
    <strong>Tips Belajar:</strong> Setelah memahami materi di atas, coba ubah pengaturan pada simulator di bawah untuk mengamati dampaknya secara langsung, lalu uji pemahamanmu di Kuis Sub-Bab.
  </div>
</section>

<div class="lesson-activity">
  <div class="lesson-activity-heading">
    <span class="eyebrow">SIMULASI INTERAKTIF SUB-BAB {{ str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>
    <h2>Praktikkan Konsep {{ $materiItem['title'] }}</h2>
  </div>
  @if(!empty($materiItem['sim_partial']))
    @includeIf('partials.' . $materiItem['sim_partial'], ['hideSimNumber' => true])
  @endif
</div>

@include('partials.quiz', [
  'quizTitle' => 'Kuis Sub-Bab ' . str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) . ': ' . $materiItem['title'],
  'quizDesc' => 'Soal khusus tentang ' . $materiItem['title'] . '. Jawab dalam batas waktu 20 detik per soal seperti format Kuis Aksi 3R.',
  'showQuizStatusBadge' => true,
])

<div class="lesson-next">
  <div>
    @if($nextMateri)
      <span class="eyebrow">LANJUT KE SUB-BAB BERIKUTNYA</span>
      <h2>{{ str_pad($currentIndex + 2, 2, '0', STR_PAD_LEFT) }}. {{ $nextMateri['title'] }}</h2>
    @else
      <span class="eyebrow">SEMUA SUB-BAB SELESAI</span>
      <h2>Siap Mengikuti Kuis Evaluasi Akhir?</h2>
    @endif
  </div>
  <div class="lesson-next-actions">
    @if($prevMateri)
      <a class="btn-next-secondary" href="{{ route('materi.detail', $prevMateri['key']) }}">← Sebelumnya</a>
    @endif
    @if($nextMateri)
      <a class="primary-button" href="{{ route('materi.detail', $nextMateri['key']) }}">Lanjut belajar</a>
    @else
      <a class="primary-button" href="{{ route('materi.evaluasi') }}">Kuis Evaluasi Akhir</a>
    @endif
  </div>
</div>
@endsection

@push('scripts')
@if(!empty($materiItem['sim_script']))
  <script src="{{ asset('js/' . $materiItem['sim_script']) }}"></script>
@endif
@php
  $subbabQuizConfig = [
    'quiz' => $subbabQuiz,
    'quizMeta' => [
      'mode' => 'subbab',
      'scoreType' => 'subbab_' . $materiItem['key'],
      'storageKey' => 'subbab_' . $materiItem['key'],
      'timePerQuestion' => 20,
      'startIcon' => '📘',
      'startTitle' => 'Siap Mengikuti Kuis Sub-Bab ' . ($currentIndex + 1) . '?',
      'startDesc' => 'Uji pemahamanmu khusus mengenai "' . $materiItem['title'] . '". Skor maksimal 100 dan langsung masuk ke leaderboard.',
      'startButtonText' => 'Mulai Kuis Sub-Bab',
      'resultTitle' => 'Kuis Sub-Bab ' . $materiItem['title'] . ' selesai!',
      'perfectAchievement' => 'Menguasai Sub-Bab ' . $materiItem['title'] . '!',
      'saveToServer' => true,
      'nextAction' => $nextMateri
        ? [
            'label' => 'Lanjut ke Sub-Bab ' . ($currentIndex + 2) . ': ' . $nextMateri['title'] . ' →',
            'url' => route('materi.detail', $nextMateri['key']),
          ]
        : [
            'label' => 'Lanjut ke Kuis Evaluasi Akhir →',
            'url' => route('materi.evaluasi'),
          ],
    ],
  ];
@endphp
<script>
  window.GAMBUT = @json($subbabQuizConfig);
</script>
<script src="{{ asset('js/quiz.js') }}"></script>
@endpush
