<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Portal TRPL SV IPB</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink min-h-screen flex flex-col">
    <header class="border-b border-rule px-5 sm:px-8 h-[72px] flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logotpl.png') }}" alt="Logo TRPL" class="w-8 h-8 object-contain">
            <span class="font-bold text-sm text-ink">TRPL SV IPB</span>
        </a>
        <a href="{{ route('login') }}" class="text-sm font-semibold text-ipb hover:underline">Kembali ke Masuk</a>
    </header>

    <main class="flex-1 flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-md bg-white border border-rule p-6 sm:p-8">
            <h1 class="font-serif font-bold text-2xl text-ink">Atur Ulang Kata Sandi</h1>
            <p class="text-sm text-ink-muted mt-1.5 mb-6">Masukkan email akun Anda. Jika terdaftar, tautan reset sekali pakai akan dikirim.</p>

            @if(session('success'))
                <div role="status" class="mb-5 border border-ipb bg-ipb-soft px-4 py-3 text-sm text-ink">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div role="alert" class="mb-5 border border-[#B42318] bg-[#FEF3F2] px-4 py-3 text-sm text-[#7A271A]">{{ session('error') }}</div>
            @endif

            <form action="{{ route('forgot-password.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email Terdaftar</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full min-h-[44px] px-3.5 bg-paper border border-rule rounded-sm text-sm text-ink focus:border-ipb focus:ring-ipb">
                </div>
                <button type="submit" class="w-full min-h-[44px] bg-ipb text-white font-semibold text-sm rounded-sm hover:bg-ipb-hover">
                    Kirim Tautan Reset
                </button>
            </form>
        </div>
    </main>
</body>
</html>
