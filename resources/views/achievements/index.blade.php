@extends('layouts.app')
@section('title', 'Semua Pencapaian - Jaga Gambut')

@section('content')
<div class="achievement-breadcrumb">
  <a href="{{ route('dashboard') }}">Dashboard</a>
  <span>›</span>
  <span>Semua Pencapaian</span>
</div>

<section class="card-section achievement-page-summary">
  <div class="achievement-summary-copy">
    <span class="eyebrow">PROGRES BELAJAR</span>
    <h1>Semua Pencapaian &amp; Lencana</h1>
    <p>Kumpulkan lencana dengan menyelesaikan aktivitas di Jaga Gambut.</p>
  </div>
  <div class="achievement-summary-count">
    <span class="achievement-summary-medal">🏅</span>
    <strong>{{ $earnedCount }} / {{ $totalCount }}</strong>
    <small>Terbuka</small>
  </div>
</section>

<section class="card-section achievement-list-section">
  <div class="section-header">
    <h2>Koleksi Lencana</h2>
    <p>Lencana akan terbuka otomatis ketika kamu memenuhi persyaratannya.</p>
  </div>
  <div class="achievement-list-grid">
    @foreach($items as $item)
      <article class="achievement-item {{ $item['earned'] ? 'is-earned' : 'is-locked' }}">
        <div class="achievement-item-icon" aria-hidden="true">
          <span>{{ $item['icon'] }}</span>
        </div>
        <div class="achievement-item-content">
          <h3>{{ $item['name'] }}</h3>
          <p>{{ $item['description'] }}</p>
          <div class="achievement-item-status">
            @if($item['earned'])
              <span class="earned-status">✓ Didapatkan</span>
            @else
              <span class="locked-status">Terkunci</span>
              <span class="lock-symbol">🔒</span>
            @endif
          </div>
        </div>
      </article>
    @endforeach
  </div>
</section>
@endsection
