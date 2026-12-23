<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Sesi Berakhir | TRPL SV IPB</title>
    <meta name="robots" content="noindex, follow">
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
<body class="bg-paper dark:bg-night-canvas text-ink dark:text-night-ink min-h-screen flex flex-col justify-center px-5">
    <div class="max-w-xl mx-auto border-l-4 border-sv pl-6 py-2">
        <p class="font-mono text-sm text-sv dark:text-sv-dark">419 · Sesi Kedaluwarsa</p>
        <h1 class="font-display font-bold text-3xl text-ink dark:text-night-ink mt-2">Formulir perlu dimuat ulang.</h1>
        <p class="mt-3 text-sm text-ink-muted dark:text-night-muted">Token keamanan halaman ini telah kedaluwarsa. Muat ulang halaman lalu kirim kembali.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ url()->previous() }}" class="min-h-[44px] px-5 inline-flex items-center bg-ipb text-white text-sm font-semibold rounded-sm hover:bg-ipb-hover">Muat Ulang</a>
            <a href="{{ url('/') }}" class="min-h-[44px] px-5 inline-flex items-center bg-white dark:bg-night-surface border border-rule dark:border-night-rule text-ink dark:text-night-ink text-sm font-semibold rounded-sm hover:border-ink">Beranda</a>
        </div>
    </div>
</body>
</html>
