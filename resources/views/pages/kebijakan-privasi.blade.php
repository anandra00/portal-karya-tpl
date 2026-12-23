@extends('layouts.app')

@section('title', 'Kebijakan Privasi - TRPL SV IPB')
@section('description', 'Kebijakan privasi, tujuan pemrosesan data, penyimpanan, dan hak subjek data Portal TRPL Sekolah Vokasi IPB sesuai UU PDP No. 27 Tahun 2022.')

@section('hero')
<x-page-header
    title="Kebijakan Privasi"
    subtitle="Ringkasan transparan mengenai pengelolaan data pribadi pengguna Portal TRPL Sekolah Vokasi IPB University sesuai UU PDP No. 27 Tahun 2022."
    code="UU PDP NO. 27/2022" />
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16 space-y-8">
    <p class="font-mono text-xs text-ink-muted dark:text-night-muted">Pembaruan terakhir: 23 Desember 2026</p>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">1. Data yang Dikumpulkan</h2>
        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            <li><strong class="text-ink dark:text-night-ink">Data Akun:</strong> nama lengkap, alamat email, dan kata sandi terenkripsi (hash) saat mendaftar atau masuk.</li>
            <li><strong class="text-ink dark:text-night-ink">Pengajuan Karya &amp; Ulasan:</strong> judul, deskripsi, nama tim, tautan proyek, berkas pratinjau/PDF, rating, dan komentar yang Anda kirimkan.</li>
            <li><strong class="text-ink dark:text-night-ink">Formulir Kontak:</strong> nama pengirim, alamat email, subjek, dan isi pesan.</li>
            <li><strong class="text-ink dark:text-night-ink">Data Teknis:</strong> cookie sesi dan keamanan (CSRF), preferensi mode terang/gelap di peramban (<span class="font-mono text-xs">localStorage</span>), serta log akses dasar untuk keamanan sistem.</li>
        </ul>
    </section>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">2. Tujuan Penggunaan Data</h2>
        <p class="text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            Data digunakan semata-mata untuk mengoperasikan layanan portal akademik: memverifikasi hak unggah karya mahasiswa (<span class="font-mono text-xs">@apps.ipb.ac.id</span>), memoderasi publikasi karya, menampilkan katalog portofolio dan ulasan, menanggapi pesan melalui halaman Kontak, serta mencegah penyalahgunaan atau serangan otomatis. Portal tidak menjual atau membagikan data pribadi kepada pihak ketiga untuk keperluan iklan.
        </p>
    </section>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">3. Keamanan &amp; Retensi Data</h2>
        <p class="text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            Seluruh transmisi dilindungi enkripsi HTTPS, cookie sesi menggunakan atribut <span class="font-mono text-xs">HttpOnly</span>, <span class="font-mono text-xs">Secure</span>, dan <span class="font-mono text-xs">SameSite=Lax</span>, serta kata sandi disimpan dalam bentuk hash satu arah. Data akun dan karya disimpan selama akun atau arsip program studi masih aktif, kecuali diminta untuk dihapus oleh pemilik data atau pengelola.
        </p>
    </section>

    <section class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8 space-y-4">
        <h2 class="font-display font-bold text-xl text-ink dark:text-night-ink">4. Hak Subjek Data</h2>
        <p class="text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
            Sesuai Undang-Undang Perlindungan Data Pribadi (UU No. 27 Tahun 2022), Anda berhak mengakses, memperbarui, menarik persetujuan, atau mengajukan penghapusan data pribadi Anda. Pengelola portal dapat dihubungi melalui:
        </p>
        <div class="pt-2 text-sm space-y-1 text-ink dark:text-night-ink">
            <p><strong>Email resmi:</strong> <a href="mailto:sv@apps.ipb.ac.id" class="text-ipb dark:text-[#8FB0FF] hover:underline">sv@apps.ipb.ac.id</a></p>
            <p><strong>Telepon:</strong> <a href="tel:02518348007" class="text-ipb dark:text-[#8FB0FF] hover:underline">(0251) 8348007</a></p>
            <p><strong>Alamat:</strong> Sekolah Vokasi IPB University, Jl. Raya Pajajaran, Kota Bogor, Jawa Barat 16128</p>
        </div>
    </section>

    <div class="flex flex-wrap gap-3 pt-2">
        <x-button :href="route('ketentuan')" variant="secondary">Baca Syarat &amp; Ketentuan</x-button>
        <x-button :href="route('kontak')" variant="primary">Ajukan Pertanyaan Data</x-button>
    </div>
</div>
@endsection
