@extends('layouts.app')
@section('title', $materiItem['title'].' - Jaga Gambut')
@section('content')
@php
  $activityTitles = [
    'gambut' => 'Lihat perbedaan gambut sehat dan terbakar',
    'hidrologi' => 'Atur tinggi muka air gambut',
    'penyebab' => 'Pilih tindakan pencegahan yang tepat',
    'dampak' => 'Lihat dampak asap bagi permukiman',
    'regulasi' => 'Uji pemahaman tentang aturan gambut',
    'peran' => 'Susun misi pemulihan gambut',
  ];
  $activityTitle = $activityTitles[$materiItem['key']] ?? 'Coba aktivitas interaktif';
@endphp
<div class="lesson-head"><a class="back-link" href="{{ route('materi') }}">← Semua materi</a><span class="eyebrow">MATERI {{ str_pad($currentIndex + 1, 2, '0', STR_PAD_LEFT) }}</span><h1>{{ $materiItem['title'] }}</h1><p>{{ $materiItem['intro'] }}</p></div>
<section class="card-section lesson-content">
  <div class="lesson-points">
    @foreach($materiItem['points'] as $point)
      <article class="lesson-point"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h2>{{ $point[0] }}</h2><p>{{ $point[1] }}</p></div></article>
    @endforeach
  </div>
</section>
<section class="lesson-activity">
  <div class="lesson-activity-heading"><span class="eyebrow">COBA SETELAH MEMBACA</span><h2>{{ $activityTitle }}</h2></div>
  @if($materiItem['key'] === 'gambut') @include('partials.compare')
  @elseif($materiItem['key'] === 'hidrologi') @include('partials.sim-peat')
  @elseif($materiItem['key'] === 'penyebab') @include('partials.dragdrop')
  @elseif($materiItem['key'] === 'dampak') @include('partials.sim-smoke')
  @elseif($materiItem['key'] === 'regulasi') @include('partials.quiz')
  @else @include('partials.dragdrop') @endif
</section>
<div class="lesson-next">
  @if(isset($allMateri[$currentIndex + 1]))
    <div><span class="eyebrow">LANJUT KE MATERI BERIKUTNYA</span><h2>{{ $allMateri[$currentIndex + 1]['title'] }}</h2></div><a class="primary-button" href="{{ route('materi.detail', $allMateri[$currentIndex + 1]['key']) }}">Lanjut belajar →</a>
  @else
    <div><span class="eyebrow">SELESAI MEMPELAJARI MATERI</span><h2>Siap mencoba simulasi?</h2></div><a class="primary-button" href="{{ route('simulasi') }}">Buka simulasi →</a>
  @endif
</div>
@endsection
@push('scripts')
@if($materiItem['key'] === 'gambut') <script src="{{ asset('js/compare.js') }}"></script>
@elseif($materiItem['key'] === 'hidrologi') <script src="{{ asset('js/sim-peat.js') }}"></script>
@elseif($materiItem['key'] === 'penyebab') <script src="{{ asset('js/dragdrop.js') }}"></script>
@elseif($materiItem['key'] === 'dampak') <script src="{{ asset('js/sim-smoke.js') }}"></script>
@elseif($materiItem['key'] === 'regulasi') <script>window.GAMBUT = { quiz: @json(config('gambut.quiz')) };</script><script src="{{ asset('js/quiz.js') }}"></script>
@else <script src="{{ asset('js/dragdrop.js') }}"></script>
@endif
@endpush
