@extends('layouts.app')
@section('title', 'Kuis — Jaga Gambut')
@section('content')
<div class="page-intro"><span class="eyebrow">UJI PEMAHAMAN</span><h1>Kuis aksi 3R</h1><p>Jawab pertanyaan berbasis situasi untuk melihat seberapa jauh kamu memahami cara menjaga gambut.</p></div>
@include('partials.quiz')
@endsection
@push('scripts')
<script>window.GAMBUT = { quiz: @json($quizQuestions ?? config('gambut.quiz')) };</script><script src="{{ asset('js/quiz.js') }}"></script>
@endpush
