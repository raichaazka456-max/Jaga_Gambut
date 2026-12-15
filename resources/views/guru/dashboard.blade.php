@extends('layouts.app')
@section('title', 'Dashboard Guru - Jaga Gambut')

@section('content')
@if(session('status'))
  <div class="guru-alert">{{ session('status') }}</div>
@endif
@if($errors->any())
  <div class="guru-alert is-error">{{ $errors->first() }}</div>
@endif

@php
  $exportQuery = array_filter([
    'search' => $filters['search'] ?? '',
    'kelas' => $filters['kelas'] ?? '',
    'status' => ($filters['status'] ?? 'all') !== 'all' ? $filters['status'] : '',
  ], fn ($v) => $v !== '');
@endphp

<section class="card-section">
  <div class="guru-header-row">
    <div class="section-header">
      <h2>Dashboard Guru — {{ $guru->name }}</h2>
      <p>Pantau progres siswa, statistik rata-rata per bab, ketuntasan KKM ({{ $kkm }}), dan export laporan nilai.</p>
    </div>
    <div class="guru-actions">
      <a class="guru-btn guru-btn-primary" href="{{ route('guru.export.excel', $exportQuery) }}">Export Excel (.xlsx)</a>
      <a class="guru-btn guru-btn-accent" href="{{ route('guru.export.pdf', $exportQuery) }}">Export PDF (.pdf)</a>
      <a class="guru-btn guru-btn-outline" href="{{ route('guru.soal.index') }}">Kelola Soal</a>
    </div>
  </div>

  <div class="facts-grid">
    <div class="fact-card">
      <div class="fact-num teal">{{ $studentCount }}</div>
      <h3>Jumlah Siswa</h3>
      <p>{{ $activeStudentsCount }} siswa sudah memiliki riwayat skor (total terdaftar: {{ $totalRegisteredStudents }}).</p>
    </div>
    <div class="fact-card">
      <div class="fact-num amber">{{ $tuntasCount }} / {{ $studentCount }}</div>
      <h3>Siswa Tuntas (KKM {{ $kkm }})</h3>
      <p>Rata-rata skor terbaik aktivitas minimal {{ $kkm }}.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num teal">{{ $totalStoredScores }}</div>
      <h3>Total Skor Tersimpan</h3>
      <p>Akumulasi {{ $totalAccumulatedPoints }} poin dari seluruh percobaan siswa.</p>
    </div>
    <div class="fact-card">
      <div class="fact-num orange">{{ $students->avg('total') ? number_format($students->avg('total'), 1) : '0.0' }}</div>
      <h3>Rata-Rata Total Terbaik</h3>
      <p>Rata-rata gabungan skor terbaik seluruh siswa pada filter aktif.</p>
    </div>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Statistik &amp; Grafik Rata-Rata per Aktivitas / Bab</h2>
    <p>Ringkasan performa siswa per bab materi, simulasi misi, evaluasi akhir, dan kuis 3R terhadap KKM {{ $kkm }}.</p>
  </div>

  <div class="guru-chart-card">
    <div class="guru-chart-head">
      <strong id="guru-chart-title">Rata-Rata Skor Terbaik per Aktivitas (Skala 0–100)</strong>
      <div class="guru-chart-toggle">
        <button type="button" class="guru-btn guru-btn-sm guru-btn-primary" data-chart-mode="average">Rata-Rata Nilai</button>
        <button type="button" class="guru-btn guru-btn-sm guru-btn-outline" data-chart-mode="tuntas">Persentase Tuntas (%)</button>
      </div>
    </div>

    <div class="guru-chart-wrap">
      <div class="guru-chart-grid" id="guru-activity-chart" data-kkm="{{ $kkm }}">
        <div class="guru-kkm-line" id="guru-kkm-line" style="bottom: {{ max(0, min(100, $kkm)) * 1.4 }}px;">
          <span class="guru-kkm-label">KKM {{ $kkm }}</span>
        </div>
        @foreach($activityStats as $stat)
          @php
            $avgHeight = (int) round($stat['average'] * 1.4);
            $barClass = $stat['attempted_count'] === 0 ? 'is-empty' : ($stat['average'] < $kkm ? 'is-below-kkm' : '');
          @endphp
          <div
            class="guru-bar-col"
            data-label="{{ $stat['label'] }}"
            data-average="{{ $stat['average'] }}"
            data-tuntas="{{ $stat['tuntas_rate'] }}"
            data-attempted="{{ $stat['attempted_count'] }}"
            title="{{ $stat['label'] }}: rata-rata {{ $stat['average'] }}, tuntas {{ $stat['tuntas_rate'] }}% ({{ $stat['attempted_count'] }} siswa)"
          >
            <span class="guru-bar-val" data-bar-val>{{ $stat['average'] }}</span>
            <div class="guru-bar {{ $barClass }}" data-bar-fill style="height: {{ max(4, $avgHeight) }}px;"></div>
            <span class="guru-bar-label">{{ $stat['short'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Aktivitas / Materi</th>
          <th>Siswa Mengerjakan</th>
          <th>Rata-Rata Nilai</th>
          <th>Siswa Tuntas (&ge; {{ $kkm }})</th>
          <th>Ketuntasan</th>
        </tr>
      </thead>
      <tbody>
        @foreach($activityStats as $stat)
          <tr>
            <td><strong>{{ $stat['label'] }}</strong></td>
            <td>{{ $stat['attempted_count'] }} / {{ $studentCount }}</td>
            <td>{{ $stat['average'] }}</td>
            <td>{{ $stat['tuntas_count'] }}</td>
            <td>
              @if($stat['attempted_count'] === 0)
                <span class="guru-badge guru-badge-muted">Belum ada data</span>
              @elseif($stat['tuntas_rate'] >= 75)
                <span class="guru-badge guru-badge-safe">{{ $stat['tuntas_rate'] }}%</span>
              @else
                <span class="guru-badge guru-badge-warn">{{ $stat['tuntas_rate'] }}%</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Daftar Siswa &amp; Rekap Skor</h2>
    <p>Klik nama siswa atau tombol Detail untuk melihat rincian Bab 1–6, pencapaian, kelas, dan reset skor.</p>
  </div>

  <form method="GET" action="{{ route('guru.dashboard') }}" class="guru-filter-form">
    <label class="guru-field">
      Cari Siswa
      <input class="guru-input" type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama, email, atau kelas...">
    </label>
    <label class="guru-field">
      Filter Kelas
      <select class="guru-select" name="kelas">
        <option value="">Semua Kelas</option>
        @foreach($availableClasses as $kelasOption)
          <option value="{{ $kelasOption }}" @selected(($filters['kelas'] ?? '') === $kelasOption)>{{ $kelasOption }}</option>
        @endforeach
        @if($hasStudentsWithoutClass)
          <option value="__none__" @selected(($filters['kelas'] ?? '') === '__none__')>Tanpa Kelas</option>
        @endif
      </select>
    </label>
    <label class="guru-field">
      Status Ketuntasan
      <select class="guru-select" name="status">
        <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>Semua Status</option>
        <option value="tuntas" @selected(($filters['status'] ?? '') === 'tuntas')>Tuntas (&ge; {{ $kkm }})</option>
        <option value="belum_tuntas" @selected(($filters['status'] ?? '') === 'belum_tuntas')>Belum Tuntas (&lt; {{ $kkm }})</option>
        <option value="active" @selected(($filters['status'] ?? '') === 'active')>Sudah Mengerjakan</option>
        <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Belum Mengerjakan</option>
      </select>
    </label>
    <div class="guru-filter-buttons">
      <button type="submit" class="guru-btn guru-btn-primary">Terapkan</button>
      <a href="{{ route('guru.dashboard') }}" class="guru-btn guru-btn-outline">Reset</a>
    </div>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Siswa</th>
          <th>Kelas</th>
          <th>Misi</th>
          <th>Sub-Bab</th>
          <th>Evaluasi</th>
          <th>Kuis 3R</th>
          <th>Total</th>
          <th>Rata-Rata</th>
          <th>Status KKM</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($students as $student)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <a href="{{ route('guru.siswa.show', $student['id']) }}"><strong>{{ $student['name'] }}</strong></a>
              <div><small style="color:var(--text-soft);">{{ $student['email'] }}</small></div>
            </td>
            <td>{{ $student['kelas'] ?: '-' }}</td>
            <td>{{ $student['dragdrop'] }}</td>
            <td>{{ $student['subbab'] }} <small style="color:var(--text-soft);">({{ $student['subbab_done'] }}/{{ $subbabCount }})</small></td>
            <td>{{ $student['evaluasi'] }}</td>
            <td>{{ $student['quiz'] }}</td>
            <td><strong>{{ $student['total'] }}</strong></td>
            <td>{{ $student['average_score'] }}</td>
            <td>
              @if($student['kkm_status'] === 'tuntas')
                <span class="guru-badge guru-badge-safe">Tuntas</span>
              @elseif($student['kkm_status'] === 'belum_tuntas')
                <span class="guru-badge guru-badge-danger">Belum Tuntas</span>
              @else
                <span class="guru-badge guru-badge-muted">Belum Mengerjakan</span>
              @endif
            </td>
            <td>
              <a class="guru-btn guru-btn-sm guru-btn-outline" href="{{ route('guru.siswa.show', $student['id']) }}">Detail</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="11" style="text-align:center;color:var(--text-soft);">Tidak ada siswa yang sesuai dengan filter saat ini.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Riwayat Skor Siswa Terbaru</h2>
    <p>20 aktivitas skor terakhir yang dikirim oleh siswa pada filter aktif.</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Nama Siswa</th>
          <th>Kelas</th>
          <th>Aktivitas</th>
          <th>Skor</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentScores as $score)
          <tr>
            <td>{{ $score->created_at?->format('d M Y H:i') }}</td>
            <td>
              @if($score->user)
                <a href="{{ route('guru.siswa.show', $score->user->id) }}"><strong>{{ $score->user->name }}</strong></a>
              @else
                -
              @endif
            </td>
            <td>{{ $score->user?->kelas ?: '-' }}</td>
            <td>{{ \App\Models\Score::labelForType($score->type) }}</td>
            <td>{{ $score->points }} / {{ $score->max_points }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align:center;color:var(--text-soft);">Belum ada skor siswa yang tersimpan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection

@push('scripts')
<script>
  (function () {
    const chart = document.getElementById('guru-activity-chart');
    if (!chart) return;

    const kkm = Number(chart.dataset.kkm || 75);
    const kkmLine = document.getElementById('guru-kkm-line');
    const title = document.getElementById('guru-chart-title');
    const buttons = document.querySelectorAll('[data-chart-mode]');

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const mode = btn.dataset.chartMode;
        buttons.forEach((b) => {
          b.classList.toggle('guru-btn-primary', b === btn);
          b.classList.toggle('guru-btn-outline', b !== btn);
        });

        if (kkmLine) {
          kkmLine.style.display = mode === 'average' ? '' : 'none';
        }
        if (title) {
          title.textContent = mode === 'average'
            ? 'Rata-Rata Skor Terbaik per Aktivitas (Skala 0–100)'
            : 'Persentase Ketuntasan Siswa per Aktivitas (%)';
        }

        chart.querySelectorAll('.guru-bar-col').forEach((col) => {
          const val = Number(mode === 'average' ? col.dataset.average : col.dataset.tuntas);
          const attempted = Number(col.dataset.attempted || 0);
          const valEl = col.querySelector('[data-bar-val]');
          const fillEl = col.querySelector('[data-bar-fill]');

          if (valEl) {
            valEl.textContent = mode === 'average' ? val : `${val}%`;
          }
          if (fillEl) {
            fillEl.style.height = `${Math.max(4, Math.round(val * 1.4))}px`;
            fillEl.classList.remove('is-empty', 'is-below-kkm');
            if (attempted === 0) {
              fillEl.classList.add('is-empty');
            } else if (mode === 'average' && val < kkm) {
              fillEl.classList.add('is-below-kkm');
            }
          }
        });
      });
    });
  })();
</script>
@endpush
