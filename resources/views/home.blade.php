@extends('layouts.app')
@section('title', 'Beranda')
@section('body-class', 'page-plain')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@endpush
@section('content')
<main class="center-screen stack">
    <h1 class="welcome-text">
        Kamu login sebagai <span class="hl">{{ $user->name }}</span>
        sebagai <span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span>
    </h1>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button id="btn-logout" type="submit" class="btn btn-primary">Logout</button>
    </form>
</main>
@endsection
