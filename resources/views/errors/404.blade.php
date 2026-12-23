<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | TRPL SV IPB</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink min-h-screen flex flex-col">
    <header class="border-b border-rule px-5 sm:px-8 h-[72px] flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logotpl.png') }}" alt="Logo TRPL" class="w-9 h-9 object-contain">
            <span class="font-bold text-sm text-ink">TRPL SV IPB</span>
        </a>
        <span class="font-mono text-xs text-ink-muted">ERROR 404</span>
    </header>

    <main class="flex-1 flex items-center">
        <div class="max-w-3xl mx-auto px-5 sm:px-8 py-16 w-full">
            <div class="border-l-4 border-sv pl-6 sm:pl-8">
                <p class="font-mono text-sm text-sv font-medium">404 · Tidak Ditemukan</p>
                <h1 class="font-serif font-bold text-3xl sm:text-5xl text-ink mt-2 leading-tight">
                    Halaman ini tidak tersedia.
                </h1>
                <p class="mt-4 text-base text-ink-muted leading-relaxed max-w-xl">
                    Alamat yang Anda buka mungkin telah berubah, salah ketik, atau belum dibuat. Pilih salah satu tautan di bawah untuk kembali ke informasi utama portal.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ url('/') }}" class="min-h-[44px] px-5 inline-flex items-center bg-ipb text-white text-sm font-semibold rounded-sm hover:bg-ipb-hover">Kembali ke Beranda</a>
                    <a href="{{ url('/karya') }}" class="min-h-[44px] px-5 inline-flex items-center bg-white border border-rule text-ink text-sm font-semibold rounded-sm hover:border-ink">Lihat Karya Mahasiswa</a>
                    <a href="{{ url('/matakuliah') }}" class="min-h-[44px] px-5 inline-flex items-center bg-white border border-rule text-ink text-sm font-semibold rounded-sm hover:border-ink">Buka Kurikulum</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-rule px-5 sm:px-8 py-5 text-xs text-ink-muted">
        Program Studi Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University
    </footer>
</body>
</html>
