<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') | ReBORN</title>
    <link rel="stylesheet" href="{{ asset('css/reborn-auth.css') }}">
</head>
<body>
<div class="auth">
    <div class="auth-brand">
        <a href="{{ url('/') }}" class="auth-logo">ReBORN</a>
        <p class="auth-tagline">Komisi ilustrasi digital, portofolio, dan blog.</p>
    </div>

    <main class="auth-main">
        <div class="auth-card">
            @if (session('status'))
                <div class="alert" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
