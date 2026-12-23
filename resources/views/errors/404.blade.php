<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | TRPL SV IPB</title>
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
<body class="bg-paper dark:bg-night-canvas text-ink dark:text-night-ink min-h-screen flex flex-col">
    <header class="bg-go-dark text-white border-b border-white/10 px-5 sm:px-8 h-[72px] flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logotpl.png') }}" width="36" height="36" alt="Logo TRPL" class="w-9 h-9 object-contain logo-circle-rim">
            <span class="font-bold text-sm text-white">TRPL SV IPB</span>
        </a>
        <span class="font-mono text-xs text-white/75">ERROR 404</span>
    </header>

    <main class="flex-1 flex items-center">
        <div class="max-w-3xl mx-auto px-5 sm:px-8 py-16 w-full">
            <div class="border-l-4 border-sv pl-6 sm:pl-8">
                <p class="font-mono text-sm text-sv dark:text-sv-dark font-medium">404 · Tidak Ditemukan</p>
                <h1 class="font-display font-bold text-3xl sm:text-5xl text-ink dark:text-night-ink mt-2 leading-tight">
                    Halaman ini tidak tersedia.
                </h1>
                <p class="mt-4 text-base text-ink-muted dark:text-night-muted leading-relaxed max-w-xl">
                    Alamat yang Anda buka mungkin telah berubah, salah ketik, atau belum dibuat. Pilih salah satu tautan di bawah untuk kembali ke informasi utama portal.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ url('/') }}" class="min-h-[44px] px-5 inline-flex items-center bg-ipb text-white text-sm font-semibold rounded-sm hover:bg-ipb-hover">Kembali ke Beranda</a>
                    <a href="{{ url('/karya') }}" class="min-h-[44px] px-5 inline-flex items-center bg-white dark:bg-night-surface border border-rule dark:border-night-rule text-ink dark:text-night-ink text-sm font-semibold rounded-sm hover:border-ink">Lihat Karya Mahasiswa</a>
                    <a href="{{ url('/matakuliah') }}" class="min-h-[44px] px-5 inline-flex items-center bg-white dark:bg-night-surface border border-rule dark:border-night-rule text-ink dark:text-night-ink text-sm font-semibold rounded-sm hover:border-ink">Buka Kurikulum</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-rule dark:border-night-rule px-5 sm:px-8 py-5 text-xs text-ink-muted dark:text-night-muted">
        Program Studi Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University
    </footer>
</body>
</html>
