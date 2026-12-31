@extends('layouts.auth')

@section('title', 'Lengkapi akun')

@section('content')
    <h1>Lengkapi akunmu</h1>
    <p class="lead">Satu langkah lagi: pilih username. Nama Google-mu tidak dipakai.</p>

    <form method="POST" action="{{ route('complete-profile.store') }}">
        @csrf

        <x-auth.field name="username" label="Username" autocomplete="username"
            hint="3 sampai 20 karakter: huruf, angka, garis bawah. Dipakai sebagai nama di antrean." />

        <div class="check">
            <input type="checkbox" id="setuju_tos" name="setuju_tos" value="1" @checked(old('setuju_tos'))
                @error('setuju_tos') aria-invalid="true" aria-describedby="setuju_tos-error" @enderror>
            <label for="setuju_tos">Saya menyetujui <a href="{{ url('/tos') }}">Syarat dan Ketentuan</a>.</label>
        </div>
        @error('setuju_tos')
            <p class="error" id="setuju_tos-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-primary">Simpan dan lanjut</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="foot">
        @csrf
        <button type="submit" class="btn-link">Keluar</button>
    </form>
@endsection
