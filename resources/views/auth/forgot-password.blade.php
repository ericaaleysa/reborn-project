@extends('layouts.auth')

@section('title', 'Lupa password')

@section('content')
    <h1>Lupa password</h1>
    <p class="lead">Masukkan emailmu, kami kirim tautan untuk mengatur ulang password.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <x-auth.field name="email" label="Email" type="email" autocomplete="email" />

        <button type="submit" class="btn btn-primary">Kirim tautan reset</button>
    </form>

    <p class="foot"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
@endsection
