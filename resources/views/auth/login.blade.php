@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1>Masuk</h1>
    <p class="lead">Masuk dengan username atau email.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-auth.field name="login" label="Username atau email" autocomplete="username" />
        <x-auth.field name="password" label="Password" type="password" autocomplete="current-password" />

        <div class="check">
            <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
            <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary">Masuk</button>
    </form>

    <p class="foot"><a href="{{ route('password.request') }}">Lupa password?</a></p>

    @if (config('services.google.client_id'))
        <div class="divider">atau</div>
        <a href="{{ route('google.redirect') }}" class="btn btn-outline">Masuk dengan Google</a>
    @endif

    <p class="foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
