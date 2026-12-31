@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1>Buat akun</h1>
    <p class="lead">Akun diperlukan untuk memesan komisi.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-auth.field name="username" label="Username" autocomplete="username"
            hint="3 sampai 20 karakter: huruf, angka, garis bawah. Dipakai sebagai nama di antrean, jadi jangan pakai nama asli kalau tidak mau." />

        <x-auth.field name="email" label="Email" type="email" autocomplete="email"
            hint="Hasil karya dikirim ke email ini. Email tidak pernah ditampilkan ke publik." />

        <x-auth.field name="password" label="Password" type="password" autocomplete="new-password"
            hint="Minimal 8 karakter." />

        <x-auth.field name="password_confirmation" label="Ulangi password" type="password" autocomplete="new-password" />

        <div class="check">
            <input type="checkbox" id="setuju_tos" name="setuju_tos" value="1" @checked(old('setuju_tos'))
                @error('setuju_tos') aria-invalid="true" aria-describedby="setuju_tos-error" @enderror>
            <label for="setuju_tos">Saya menyetujui <a href="{{ url('/tos') }}">Syarat dan Ketentuan</a>.</label>
        </div>
        @error('setuju_tos')
            <p class="error" id="setuju_tos-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>

    @if (config('services.google.client_id'))
        <div class="divider">atau</div>
        <a href="{{ route('google.redirect') }}" class="btn btn-outline">Daftar dengan Google</a>
    @endif

    <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
