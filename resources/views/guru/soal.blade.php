@extends('layouts.app')
@section('title', 'Kelola Soal - Jaga Gambut')

@section('content')
@if(session('status'))
  <div class="guru-alert">{{ session('status') }}</div>
@endif
@if($errors->any())
  <div class="guru-alert is-error">{{ $errors->first() }}</div>
@endif

<section class="card-section">
  <div class="guru-header-row">
    <div class="section-header">
      <h2>Kelola Bank Soal</h2>
      <p>Tambah, ubah, atau kembalikan soal kuis yang dikerjakan siswa. Perubahan langsung berlaku di halaman kuis dan penilaian server.</p>
    </div>
    <div class="guru-actions">
      <a class="guru-btn guru-btn-outline" href="{{ route('guru.dashboard') }}">← Dashboard Guru</a>
    </div>
  </div>

  <div class="guru-scope-tabs">
    @foreach($scopes as $scopeKey => $scopeMeta)
      <a
        href="{{ route('guru.soal.index', ['scope' => $scopeKey]) }}"
        class="guru-scope-tab {{ $activeScope === $scopeKey ? 'is-active' : '' }}"
      >{{ $scopeMeta['label'] }}</a>
    @endforeach
  </div>

  <div class="guru-header-row" style="margin-bottom:0;">
    <div>
      <strong>{{ $activeMeta['label'] }}</strong>
      <span class="guru-badge {{ $isCustomized ? 'guru-badge-safe' : 'guru-badge-muted' }}" style="margin-left:6px;">
        {{ $isCustomized ? 'Mode Kustom (Database)' : 'Soal Bawaan (Default)' }}
      </span>
      <span style="margin-left:8px;font-size:12px;color:var(--text-soft);">Total {{ count($questions) }} soal</span>
    </div>
    <div class="guru-actions">
      @if($isCustomized)
        <form method="POST" action="{{ route('guru.soal.reset', $activeScope) }}" onsubmit="return confirm('Kembalikan kategori ini ke soal bawaan Jaga Gambut? Semua edit kustom di kategori ini akan dihapus.');">
          @csrf
          <button type="submit" class="guru-btn guru-btn-danger guru-btn-sm">Reset ke Soal Bawaan</button>
        </form>
      @else
        <form method="POST" action="{{ route('guru.soal.enable', $activeScope) }}">
          @csrf
          <button type="submit" class="guru-btn guru-btn-primary guru-btn-sm">Aktifkan Mode Edit Soal</button>
        </form>
      @endif
    </div>
  </div>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Tambah Soal Baru</h2>
    <p>Menambah soal baru pada kategori <strong>{{ $activeMeta['label'] }}</strong>.</p>
  </div>

  <form method="POST" action="{{ route('guru.soal.store', $activeScope) }}" style="display:grid;gap:12px;">
    @csrf
    @if($activeMeta['has_bab'])
      <label class="guru-field">
        Label Bab (opsional)
        <input class="guru-input" type="text" name="bab_label" value="{{ old('bab_label') }}" placeholder="Contoh: Bab 1 • Apa Itu Gambut?">
      </label>
    @endif

    <label class="guru-field">
      Pertanyaan
      <textarea class="guru-textarea" name="question" rows="2" required placeholder="Tuliskan teks pertanyaan...">{{ old('question') }}</textarea>
    </label>

    <div class="guru-options-grid">
      @for($i = 0; $i < $activeMeta['option_count']; $i++)
        @php $letter = chr(65 + $i); @endphp
        <label class="guru-field">
          Pilihan {{ $letter }}
          <input class="guru-input" type="text" name="options[{{ $i }}]" value="{{ old("options.$i") }}" required placeholder="Isi pilihan {{ $letter }}">
        </label>
      @endfor
    </div>

    <div style="display:grid;grid-template-columns:220px 1fr;gap:12px;">
      <label class="guru-field">
        Jawaban Benar
        <select class="guru-select" name="answer" required>
          @for($i = 0; $i < $activeMeta['option_count']; $i++)
            @php $letter = chr(65 + $i); @endphp
            <option value="{{ $i }}" @selected((string) old('answer', '0') === (string) $i)>Pilihan {{ $letter }}</option>
          @endfor
        </select>
      </label>
      <label class="guru-field">
        Pembahasan Jawaban
        <input class="guru-input" type="text" name="explanation" value="{{ old('explanation') }}" required placeholder="Penjelasan singkat mengapa jawaban tersebut benar...">
      </label>
    </div>

    <div>
      <button type="submit" class="guru-btn guru-btn-accent">Tambah Soal</button>
    </div>
  </form>
</section>

<section class="card-section">
  <div class="section-header">
    <h2>Daftar Soal ({{ count($questions) }})</h2>
    <p>{{ $isCustomized ? 'Anda dapat mengubah atau menghapus masing-masing soal di bawah ini.' : 'Klik "Aktifkan Mode Edit Soal" di atas untuk mengedit atau menghapus soal bawaan.' }}</p>
  </div>

  @foreach($questions as $index => $q)
    <div class="guru-soal-card">
      <div class="guru-soal-head">
        <div>
          <strong>Soal #{{ $index + 1 }}</strong>
          @if(!empty($q['bab']))
            <span class="guru-badge guru-badge-muted" style="margin-left:6px;">{{ $q['bab'] }}</span>
          @endif
        </div>
        @if($isCustomized && isset($q['id']))
          <form method="POST" action="{{ route('guru.soal.destroy', $q['id']) }}" onsubmit="return confirm('Hapus soal ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="guru-btn guru-btn-danger guru-btn-sm">Hapus</button>
          </form>
        @endif
      </div>

      @if($isCustomized && isset($q['id']))
        <form method="POST" action="{{ route('guru.soal.update', $q['id']) }}" style="display:grid;gap:10px;">
          @csrf
          @method('PUT')
          @if($activeMeta['has_bab'])
            <label class="guru-field">
              Label Bab
              <input class="guru-input" type="text" name="bab_label" value="{{ $q['bab'] ?? '' }}">
            </label>
          @endif
          <label class="guru-field">
            Pertanyaan
            <textarea class="guru-textarea" name="question" rows="2" required>{{ $q['q'] }}</textarea>
          </label>
          <div class="guru-options-grid">
            @foreach($q['options'] as $optIdx => $optText)
              @php $letter = chr(65 + $optIdx); @endphp
              <label class="guru-field">
                Pilihan {{ $letter }}
                <input class="guru-input" type="text" name="options[{{ $optIdx }}]" value="{{ $optText }}" required>
              </label>
            @endforeach
          </div>
          <div style="display:grid;grid-template-columns:200px 1fr auto;gap:10px;align-items:end;">
            <label class="guru-field">
              Jawaban Benar
              <select class="guru-select" name="answer" required>
                @foreach($q['options'] as $optIdx => $optText)
                  @php $letter = chr(65 + $optIdx); @endphp
                  <option value="{{ $optIdx }}" @selected((int) $q['answer'] === $optIdx)>Pilihan {{ $letter }}</option>
                @endforeach
              </select>
            </label>
            <label class="guru-field">
              Pembahasan
              <input class="guru-input" type="text" name="explanation" value="{{ $q['exp'] }}" required>
            </label>
            <button type="submit" class="guru-btn guru-btn-primary">Simpan</button>
          </div>
        </form>
      @else
        <p style="margin:6px 0 8px;color:#18352e;font-weight:600;">{{ $q['q'] }}</p>
        <div class="guru-options-grid">
          @foreach($q['options'] as $optIdx => $optText)
            @php $letter = chr(65 + $optIdx); @endphp
            <div class="guru-opt-pill {{ (int) $q['answer'] === $optIdx ? 'is-answer' : '' }}">
              <strong>{{ $letter }}.</strong> {{ $optText }}
              @if((int) $q['answer'] === $optIdx)
                <span style="margin-left:4px;">✓</span>
              @endif
            </div>
          @endforeach
        </div>
        <p style="margin:6px 0 0;font-size:12px;"><strong>Pembahasan:</strong> {{ $q['exp'] }}</p>
      @endif
    </div>
  @endforeach
</section>
@endsection
