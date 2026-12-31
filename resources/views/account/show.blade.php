@extends('layouts.auth')

@section('title', 'Akun saya')

@section('content')
    <h1>Akun saya</h1>
    <p class="lead">Halo, {{ $user->username }}.</p>

    <section>
        <h2>Profil</h2>

        <form method="POST" action="{{ route('account.username') }}">
            @csrf
            @method('PATCH')
            <x-auth.field name="username" label="Username" :value="$user->username" autocomplete="username"
                hint="Username baru tidak mengubah nama di pesanan yang sudah ada." />
            <button type="submit" class="btn btn-primary">Simpan username</button>
        </form>

        <div class="field" style="margin-top:1rem">
            <label>Email</label>
            <div class="readonly">{{ $user->email }}</div>
            <p class="hint">Email tidak bisa diubah dari sini.</p>
        </div>
    </section>

    <section class="section">
        <h2>{{ $user->hasPassword() ? 'Ganti password' : 'Atur password' }}</h2>

        @unless ($user->hasPassword())
            <p class="hint">Kamu masuk dengan Google. Atur password kalau ingin juga bisa masuk dengan email.</p>
        @endunless

        <form method="POST" action="{{ route('account.password') }}">
            @csrf
            @method('PUT')

            @if ($user->hasPassword())
                <x-auth.field name="current_password" label="Password saat ini" type="password" autocomplete="current-password" />
            @endif

            <x-auth.field name="password" label="Password baru" type="password" autocomplete="new-password"
                hint="Minimal 8 karakter." />
            <x-auth.field name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" />

            <button type="submit" class="btn btn-primary">Simpan password</button>
        </form>
    </section>

    <section class="section">
        <h2>Keluar</h2>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline">Keluar</button>
        </form>
    </section>

    <section class="section">
        <h2>Hapus akun</h2>
        <p>
            Akun tidak dihapus dari website. Untuk mengajukan penghapusan, kirim email ke
            <a href="mailto:{{ $contactEmail }}?subject=Hapus%20akun">{{ $contactEmail }}</a>
            dari alamat email akunmu dengan subjek "Hapus akun".
        </p>
        <p class="hint">
            Selama masih ada pesanan berlangsung, penghapusan baru diproses setelah pesanan selesai.
            Data pesanan tetap tersimpan.
        </p>
    </section>

    <p class="foot"><a href="{{ url('/') }}">Kembali ke Beranda</a></p>
@endsection
