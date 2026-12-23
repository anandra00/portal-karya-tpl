<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Portal TRPL SV IPB</title>
    <meta name="description" content="Atur ulang kata sandi akun Portal TRPL Sekolah Vokasi IPB University.">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            try {
                if (localStorage.getItem('theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper dark:bg-night-canvas text-ink dark:text-night-ink min-h-screen flex flex-col">
    <header class="bg-go-dark text-white border-b border-white/10 px-5 sm:px-8 h-[72px] flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logotpl.png') }}" width="36" height="36" alt="Logo TRPL" class="w-9 h-9 object-contain logo-circle-rim">
            <span class="font-bold text-sm text-white">TRPL SV IPB</span>
        </a>
        <a href="{{ route('login') }}" class="text-sm font-semibold text-white/85 hover:text-white">Kembali ke Masuk</a>
    </header>

    <main class="flex-1 flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-md bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8">
            <h1 class="font-display font-bold text-2xl text-ink dark:text-night-ink">Atur Ulang Kata Sandi</h1>
            <p class="text-sm text-ink-muted dark:text-night-muted mt-1.5 mb-6">Masukkan email akun Anda. Jika terdaftar, tautan reset sekali pakai akan dikirim.</p>

            @if(session('success'))
                <div role="status" class="mb-5 border border-ipb bg-ipb-soft dark:bg-[#172546] px-4 py-3 text-sm text-ink dark:text-night-ink">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div role="alert" class="mb-5 border border-[#B42318] bg-[#FEF3F2] dark:bg-[#3A1614] px-4 py-3 text-sm text-[#7A271A] dark:text-[#FCA5A5]">{{ session('error') }}</div>
            @endif

            <form action="{{ route('forgot-password.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Email Terdaftar</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                </div>
                <button type="submit" class="w-full min-h-[44px] bg-ipb text-white font-semibold text-sm rounded-sm hover:bg-ipb-hover">
                    Kirim Tautan Reset
                </button>
            </form>
        </div>
    </main>
</body>
</html>
