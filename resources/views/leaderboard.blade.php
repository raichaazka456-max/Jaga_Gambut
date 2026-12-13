@extends('layouts.app')
@section('title', 'Leaderboard - Jaga Gambut')

@section('content')
<section class="card-section">
  <div class="section-header">
    <h2>Leaderboard</h2>
    <p>Peringkat berdasarkan gabungan skor terbaik Misi Drag &amp; Drop (maks 100), Kuis Sub-Bab (6 bab &times; maks 100), Kuis Evaluasi Akhir (maks 100), dan Kuis Aksi 3R (maks 100).</p>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Misi</th>
          <th>Sub-Bab</th>
          <th>Evaluasi</th>
          <th>Kuis 3R</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
          <tr class="{{ auth()->id() == $r['user_id'] ? 'lb-me' : '' }}">
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r['name'] }}</td>
            <td>{{ $r['dragdrop'] }}</td>
            <td>{{ $r['subbab'] }} <small style="color:var(--text-soft);">({{ $r['subbab_done'] }}/{{ $subbabCount }})</small></td>
            <td>{{ $r['evaluasi'] }}</td>
            <td>{{ $r['quiz'] }}</td>
            <td><strong>{{ $r['total'] }}</strong></td>
          </tr>
        @empty
          <tr><td colspan="7" style="text-align:center;color:var(--text-soft);">Belum ada skor. Jadilah yang pertama!</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @guest
    <p class="compare-desc" style="margin-top:1rem;"><a class="btn-link" href="{{ route('login') }}">Masuk</a> atau <a class="btn-link" href="{{ route('register') }}">Daftar</a> agar skormu tercatat.</p>
  @endguest
</section>
@endsection
