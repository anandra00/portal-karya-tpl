<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak | TRPL SV IPB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink min-h-screen flex flex-col justify-center px-5">
    <div class="max-w-xl mx-auto border-l-4 border-sv pl-6 py-2">
        <p class="font-mono text-sm text-sv">403 · Akses Ditolak</p>
        <h1 class="font-serif font-bold text-3xl text-ink mt-2">Anda tidak memiliki izin membuka halaman ini.</h1>
        <p class="mt-3 text-sm text-ink-muted">Kembali ke beranda atau masuk menggunakan akun yang memiliki hak akses.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ url('/') }}" class="min-h-[44px] px-5 inline-flex items-center bg-ipb text-white text-sm font-semibold rounded-sm">Kembali ke Beranda</a>
            <a href="{{ url('/login') }}" class="min-h-[44px] px-5 inline-flex items-center bg-white border border-rule text-ink text-sm font-semibold rounded-sm">Masuk Akun</a>
        </div>
    </div>
</body>
</html>
