@extends('layouts.app')
@section('title', 'Materi Belajar - Jaga Gambut')
@section('content')
<div class="page-intro"><span class="eyebrow">JALUR BELAJAR</span><h1>Materi tentang gambut</h1><p>Pelajari satu topik, lalu langsung coba simulasi yang berkaitan dengannya.</p></div>
<section class="card-section materi-index">
  <div class="materi-index-grid">
    @foreach($materi as $m)
      <a class="materi-index-card" href="{{ route('materi.detail', $m['key']) }}">
        <span class="materi-index-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <h2>{{ $m['title'] }}</h2><p>{{ $m['intro'] }}</p><strong>Pelajari &amp; coba simulasi →</strong>
      </a>
    @endforeach
  </div>
</section>
@endsection
