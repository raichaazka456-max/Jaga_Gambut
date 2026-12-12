@extends('layouts.app')

@section('title', $materiItem['title'] . ' - Jaga Gambut')

@section('content')
<style>
  .subbab-topbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
  }

  .subbab-split {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 1.5rem;
    align-items: stretch;
    margin-bottom: 2rem;
  }

  @media (max-width: 1024px) {
    .subbab-split {
      grid-template-columns: 1fr;
    }
  }

  .subbab-left-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    margin-bottom: 0 !important;
  }

  .materi-points-stack {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    flex: 1;
    justify-content: space-between;
  }

  .materi-point-box {
    background: rgba(78, 130, 99, 0.06);
    border: 1px solid rgba(78, 130, 99, 0.22);
    border-left: 4px solid var(--moss-primary, #4e8263);
    border-radius: 12px;
    padding: 1.15rem 1.25rem;
  }

  .materi-point-box h3 {
    font-size: 1.02rem;
    font-weight: 800;
    color: #234d35;
    margin-bottom: 0.45rem;
  }

  .materi-point-box p {
    font-size: 0.93rem;
    line-height: 1.65;
    color: #3a473f;
  }

  .subbab-right-col {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }

  .subbab-media-box {
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid rgba(78, 130, 99, 0.25);
    background: #ffffff;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
  }

  .subbab-media-box img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
  }

  .subbab-media-caption {
    padding: 0.7rem 1.15rem;
    font-size: 0.84rem;
    color: #4a5950;
    background: #f6f9f6;
    border-top: 1px solid rgba(78, 130, 99, 0.15);
  }

  /* Rapikan tampilan simulasi di dalam kolom kanan */
  .subbab-sim-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .subbab-sim-wrapper .card-section {
    margin-bottom: 0 !important;
    padding: 1.35rem !important;
    flex: 1;
  }

  .subbab-sim-wrapper .section-header h2 {
    font-size: 1.22rem !important;
  }

  .subbab-sim-wrapper .sim-grid {
    grid-template-columns: 1fr !important;
    gap: 1rem !important;
  }

  /* Kuis Sub-Bab */
  .subbab-quiz-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.85rem;
    margin-bottom: 1.35rem;
  }

  .subbab-quiz-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.85rem;
    margin-top: 1.4rem;
    padding-top: 1.2rem;
    border-top: 1px solid rgba(78, 130, 99, 0.2);
  }

  .btn-moss {
    background: var(--moss-primary, #4e8263);
    color: #ffffff !important;
    padding: 0.72rem 1.25rem;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border-radius: 10px;
    font-weight: 700;
  }

  .btn-amber-eval {
    background: var(--amber, #d99b26);
    color: #1c221e !important;
    padding: 0.75rem 1.35rem;
    font-size: 0.92rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border-radius: 10px;
    font-weight: 800;
  }

  .subbab-nav-links {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
  }
</style>

<div class="subbab-topbar">
  <a href="{{ route('materi') }}" class="btn-reset" style="text-decoration: none; display: inline-flex; align-items: center;">
    ← Kembali ke Daftar Materi
  </a>
  <span class="pill">Sub-Bab {{ str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($allMateri), 2, '0', STR_PAD_LEFT) }}</span>
</div>

<div class="page-intro">
  <span class="eyebrow">SUB-BAB {{ str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) }} • JALUR BELAJAR</span>
  <h1>{{ $materiItem['title'] }}</h1>
  <p>{{ $materiItem['intro'] }}</p>
</div>

<div class="subbab-split">
  <section class="card-section subbab-left-card">
    <div>
      <div class="section-header">
        <h2>Penjelasan Materi</h2>
        <p>Pahami konsep utama sebelum mencoba simulasi di samping.</p>
      </div>

      <div class="materi-points-stack">
        @foreach($materiItem['points'] as $point)
          <div class="materi-point-box">
            <h3>{{ $point[0] }}</h3>
            <p>{{ $point[1] }}</p>
          </div>
        @endforeach
      </div>
    </div>

    <div style="margin-top: 1.25rem; padding: 0.95rem 1.1rem; border-radius: 12px; background: rgba(217, 155, 38, 0.1); border: 1px solid rgba(217, 155, 38, 0.3); font-size: 0.88rem; color: #5c4312;">
      <strong>Tips Belajar:</strong> Coba ubah slider atau tombol pada simulasi di sebelah kanan untuk melihat langsung pengaruh teori di atas terhadap kondisi gambut, lalu kerjakan kuis di bawah.
    </div>
  </section>

  <div class="subbab-right-col">
    <div class="subbab-media-box">
      <img src="{{ asset($extra['image']) }}" alt="{{ $materiItem['title'] }}">
      <div class="subbab-media-caption">
        {{ $extra['image_caption'] }}
      </div>
    </div>

    <div class="subbab-sim-wrapper">
      @includeIf('partials.' . $extra['sim_partial'])
    </div>
  </div>
</div>

<section class="card-section" id="subbab-quiz-section">
  <div class="subbab-quiz-header">
    <div class="section-header" style="margin-bottom: 0;">
      <h2>Kuis Sub-Bab: {{ $materiItem['title'] }}</h2>
      <p>Uji pemahamanmu pada topik ini sebelum lanjut ke materi berikutnya.</p>
    </div>
    <span id="subbab-score-badge" class="pill">Belum Dikerjakan</span>
  </div>

  <div class="quiz-list" id="subbab-quiz-container"></div>

  <div class="subbab-quiz-actions">
    <button type="button" id="btn-submit-subbab-quiz" class="btn-moss">
      Periksa Jawaban Sub-Bab
    </button>

    <div class="subbab-nav-links">
      @if($currentIndex > 0)
        <a href="{{ route('materi.detail', $allMateri[$currentIndex - 1]['key']) }}" class="btn-reset" style="text-decoration: none; display: inline-flex; align-items: center;">
          ← Sub-Bab Sebelumnya
        </a>
      @endif

      @if($nextMateri)
        <a href="{{ route('materi.detail', $nextMateri['key']) }}" class="btn-moss">
          Lanjut: {{ $nextMateri['title'] }} →
        </a>
      @else
        <a href="{{ route('kuis') }}" class="btn-amber-eval">
          Lanjut ke Kuis Evaluasi Akhir →
        </a>
      @endif
    </div>
  </div>
</section>

<script>
  window.SUBBAB_QUIZ_DATA = @json($extra['quiz']);
</script>
@endsection

@push('scripts')
@if(!empty($extra['sim_script']))
  <script src="{{ asset('js/' . $extra['sim_script']) }}"></script>
@endif
<script src="{{ asset('js/subbab-quiz.js') }}"></script>
@endpush