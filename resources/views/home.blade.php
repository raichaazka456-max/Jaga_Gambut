@extends('layouts.app')

@section('content')
  @include('partials.hero')
  <section class="home-paths">
    <div class="section-header"><h2>Mulai dari yang ingin kamu pahami</h2><p>Belajar singkat, lalu coba sendiri melalui aktivitas interaktif.</p></div>
    <div class="home-path-grid">
      <a href="{{ route('materi') }}" class="home-path"><span>01</span><strong>Baca materi</strong><small>Kenali gambut dan penyebab kebakaran.</small><b>→</b></a>
      <a href="{{ route('simulasi') }}" class="home-path"><span>02</span><strong>Coba simulasi</strong><small>Lihat hubungan air, api, asap, dan karbon.</small><b>→</b></a>
      <a href="{{ route('misi') }}" class="home-path"><span>03</span><strong>Selesaikan misi</strong><small>Pilih tindakan yang membantu gambut tetap aman.</small><b>→</b></a>
      <a href="{{ route('kuis') }}" class="home-path"><span>04</span><strong>Uji pemahaman</strong><small>Jawab kuis aksi 3R berbasis situasi.</small><b>→</b></a>
    </div>
  </section>
@endsection
