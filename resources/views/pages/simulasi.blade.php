@extends('layouts.app')
@section('title', 'Simulasi — Jaga Gambut')
@section('content')
<div class="page-intro">
  <span class="eyebrow">BELAJAR DENGAN MENCOBA</span>
  <h1>Simulasi gambut</h1>
  <p>Ubah satu kondisi dan amati dampaknya. Gunakan 7 simulasi interaktif ini untuk memahami hubungan air, api, asap, karbon, subsiden, dan restorasi gambut.</p>
</div>

@include('partials.sim-peat')
@include('partials.sim-smoke')
@include('partials.sim-carbon')
@include('partials.sim-subsidence')
@include('partials.sim-paludi')
@include('partials.sim-firefighting')
@include('partials.sim-hydro')
@endsection

@push('scripts')
<script src="{{ asset('js/sim-peat.js') }}"></script>
<script src="{{ asset('js/sim-smoke.js') }}"></script>
<script src="{{ asset('js/sim-carbon.js') }}"></script>
<script src="{{ asset('js/sim-subsidence.js') }}"></script>
<script src="{{ asset('js/sim-paludi.js') }}"></script>
<script src="{{ asset('js/sim-firefighting.js') }}"></script>
<script src="{{ asset('js/sim-hydro.js') }}"></script>
@endpush
