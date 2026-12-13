<div class="subbab-topbar">
  <a href="{{ route('materi') }}" class="btn-reset subbab-back-btn">← Daftar Materi</a>
  <span class="pill">{{ $progressPill }}</span>
</div>

<nav class="materi-stepper" aria-label="Navigasi Sub-Bab Materi">
  @foreach($allMateri as $index => $item)
    <a
      href="{{ route('materi.detail', $item['key']) }}"
      class="materi-step {{ ($activeKey ?? '') === $item['key'] ? 'is-active' : '' }}"
      data-step-key="subbab_{{ $item['key'] }}">
      <span class="step-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
      <span class="step-title">{{ $item['title'] }}</span>
    </a>
  @endforeach
  <a
    href="{{ route('materi.evaluasi') }}"
    class="materi-step is-eval {{ ($activeKey ?? '') === 'evaluasi' ? 'is-active' : '' }}"
    data-step-key="evaluasi_akhir">
    <span class="step-num">★</span>
    <span class="step-title">Evaluasi Akhir</span>
  </a>
</nav>
