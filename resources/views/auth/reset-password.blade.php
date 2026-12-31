@extends('layouts.auth')

@section('title', 'Atur ulang password')

@section('content')
    <h1>Atur ulang password</h1>
    <p class="lead">Buat password baru untuk akunmu.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-auth.field name="email" label="Email" type="email" :value="$email" autocomplete="email" />
        <x-auth.field name="password" label="Password baru" type="password" autocomplete="new-password"
            hint="Minimal 8 karakter." />
        <x-auth.field name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" />

        <button type="submit" class="btn btn-primary">Simpan password</button>
    </form>
@endsection
