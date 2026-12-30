<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Stokita</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
</head>
<body class="login-page">
<main class="login-card">
    <x-brand-logo class="login-brand" />
    <p class="eyebrow">SELAMAT DATANG</p>
    <h1>Masuk ke akun Anda</h1>
    <p class="muted">Kelola persediaan dengan lebih mudah dan teratur.</p>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="form-stack">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="username" required autofocus>
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
        <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="button button-primary button-full" type="submit">Masuk ke dashboard <span>→</span></button>
    </form>
    <p class="login-note">Gunakan akun demo yang tersedia pada README untuk masuk.</p>
</main>
</body>
</html>
