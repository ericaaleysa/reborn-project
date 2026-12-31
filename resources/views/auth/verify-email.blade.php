@extends('layouts.auth')

@section('title', 'Verifikasi email')

@section('content')
    <h1>Verifikasi email</h1>
    <p class="lead">
        Kami mengirim tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>.
        Klik tautan itu supaya kamu bisa memesan. Cek juga folder spam.
    </p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Kirim ulang tautan verifikasi</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="foot">
        @csrf
        <button type="submit" class="btn-link">Keluar</button>
    </form>
@endsection
