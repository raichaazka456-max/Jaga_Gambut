@extends('layouts.app')
@section('title', 'Simulasi — Jaga Gambut')
@section('content')
<div class="page-intro"><span class="eyebrow">BELAJAR DENGAN MENCOBA</span><h1>Simulasi gambut</h1><p>Ubah satu kondisi dan amati dampaknya. Gunakan simulasi ini untuk memahami hubungan air, api, asap, dan karbon.</p></div>
@include('partials.sim-peat')
@include('partials.sim-smoke')
@include('partials.sim-carbon')
@endsection
@push('scripts')
<script src="{{ asset('js/sim-peat.js') }}"></script><script src="{{ asset('js/sim-smoke.js') }}"></script><script src="{{ asset('js/sim-carbon.js') }}"></script>
@endpush
