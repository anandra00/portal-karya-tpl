@extends('layouts.app')

@section('title', 'Syarat & Ketentuan - TRPL SV IPB')
@section('description', 'Syarat dan ketentuan penggunaan Portal TRPL Sekolah Vokasi IPB, aturan unggah karya mahasiswa, orisinalitas, dan hak cipta.')

@section('hero')
<x-page-header
    title="Syarat & Ketentuan"
    subtitle="Ketentuan penggunaan portal akademik, pengajuan karya mahasiswa, serta tanggung jawab hak cipta."
    code="KETENTUAN PORTAL" />
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16 space-y-8">
    <p class="font-mono text-xs text-ink-muted dark:text-night-muted">Pembaruan terakhir: 23 Desember 2026</p>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">1. Penggunaan Portal &amp; Akun</h2>
        <p class="text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            Portal ini dikelola sebagai katalog informasi akademik dan portofolio karya Program Studi Sarjana Terapan (D4) Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University. Pengajuan karya mahasiswa dibatasi bagi pemilik email resmi <span class="font-mono text-xs">@apps.ipb.ac.id</span> serta pengelola portal yang berwenang. Pengguna bertanggung jawab menjaga kerahasiaan kata sandi masing-masing.
        </p>
    </section>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">2. Orisinalitas &amp; Hak Cipta Karya</h2>
        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            <li>Setiap karya yang diajukan harus merupakan karya asli tim pembuat dan tidak melanggar hak cipta, merek dagang, atau lisensi pihak ketiga.</li>
            <li>Hak cipta karya tetap dimiliki oleh mahasiswa/tim pembuat, dengan izin tayang non-eksklusif pada katalog publik portal TRPL SV IPB untuk keperluan dokumentasi akademik dan promosi program studi.</li>
            <li>Berkas yang diunggah wajib bebas dari malware, data pribadi sensitif tanpa izin, dan konten melanggar hukum.</li>
        </ul>
    </section>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">3. Moderasi &amp; Penghapusan Konten</h2>
        <p class="text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            Seluruh pengajuan karya melalui proses pemeriksaan pengelola sebelum dipublikasikan. Pengelola berhak menolak, menyunting metadata tampilan, atau menurunkan karya dan ulasan yang tidak sesuai pedoman akademik, mengandung spam, atau melanggar hak pihak lain. Permintaan koreksi atau penurunan konten dapat disampaikan melalui halaman <a href="{{ route('kontak') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Kontak</a>.
        </p>
    </section>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">4. Keterkaitan dengan Kebijakan Privasi</h2>
        <p class="text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            Dengan mendaftar akun, mengirim formulir kontak, atau mengunggah karya, Anda memahami dan menyetujui pengelolaan data sebagaimana dijelaskan pada halaman <a href="{{ route('privasi') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Kebijakan Privasi</a>.
        </p>
    </section>
</div>
@endsection
