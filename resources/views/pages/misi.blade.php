@extends('layouts.app')
@section('title', 'Misi — Jaga Gambut')
@section('content')
<div class="page-intro"><span class="eyebrow">MISI PEMBELAJARAN</span><h1>Pulihkan lahan gambut</h1><p>Tempatkan setiap tindakan pada kondisi lahan yang tepat. Kamu bisa menyeret kartu atau mengetuk kartu lalu zona tujuan.</p></div>
@include('partials.dragdrop')
@endsection
@push('scripts')<script src="{{ asset('js/dragdrop.js') }}"></script>@endpush
