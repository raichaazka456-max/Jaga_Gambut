@extends('layouts.app')
@section('title', 'Perbandingan Ekosistem — Jaga Gambut')
@section('content')
<div class="page-intro"><span class="eyebrow">LIHAT PERBEDAANNYA</span><h1>Gambut sehat dan gambut terbakar</h1><p>Bandingkan kondisi gambut dari sisi karbon, udara, habitat, serta kehidupan masyarakat.</p></div>
@include('partials.compare')
@endsection
@push('scripts')<script src="{{ asset('js/compare.js') }}"></script>@endpush
