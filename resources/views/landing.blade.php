@extends('layouts.app')
@section('title', 'Selamat Datang')
@section('body-class', 'page-plain')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@endpush
@section('content')
<main class="center-screen">
    <a id="btn-masuk-daftar" href="{{ route('login') }}" class="btn btn-primary">Masuk &amp; Daftar</a>
</main>
@endsection
