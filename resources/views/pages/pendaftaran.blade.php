@extends('layouts.app')

@section('title', 'Pendaftaran Mahasiswa Baru - TRPL SV IPB')
@section('description', 'Informasi awal penerimaan mahasiswa baru D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB melalui jalur SNBP, SNBT, dan Seleksi Mandiri.')

@section('hero')
<x-page-header
    title="Pendaftaran"
    subtitle="Informasi awal penerimaan mahasiswa baru Program Sarjana Terapan (D4) TRPL Sekolah Vokasi IPB."
    code="ADMISI IPB" />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-7 space-y-6">
            <h2 class="font-serif font-bold text-2xl sm:text-3xl text-ink dark:text-night-ink">Jalur Penerimaan Resmi</h2>
            <p class="text-base text-ink-muted dark:text-night-muted leading-relaxed">
                Seluruh proses seleksi, jadwal resmi, persyaratan berkas, dan informasi biaya pendidikan dikelola secara terpusat oleh portal Admisi IPB University.
            </p>

            <div class="border border-rule dark:border-night-rule bg-white dark:bg-night-surface divide-y divide-rule dark:divide-night-rule text-sm">
                <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">SNBP / SNBT</span>
                    <span class="sm:col-span-2 text-ink-muted dark:text-night-muted">[PERLU DIISI: rincian daya tampung dan jadwal tahun berjalan]</span>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">Seleksi Mandiri IPB</span>
                    <span class="sm:col-span-2 text-ink-muted dark:text-night-muted">[PERLU DIISI: syarat peserta dan tanggal pembukaan]</span>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">Biaya Pendidikan (UKT)</span>
                    <span class="sm:col-span-2 text-ink-muted dark:text-night-muted">[PERLU DIISI: tautan resmi penetapan UKT Sekolah Vokasi]</span>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">Struktur Studi</span>
                    <span class="sm:col-span-2 text-ink dark:text-night-ink">Sarjana Terapan (D4), 8 semester ({{ $totalMatkul }} mata kuliah terdata di katalog)</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <x-button href="https://admisi.ipb.ac.id" variant="primary" target="_blank" rel="noopener noreferrer">
                    <span>Buka Portal Admisi IPB</span>
                    <x-icon name="external" class="w-4 h-4" />
                </x-button>
                <x-button :href="route('matakuliah.user')" variant="secondary">Pelajari Kurikulum</x-button>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule">
                <img src="{{ asset('images/gunung-gede.webp') }}" width="1280" height="854" loading="lazy" alt="Kampus Sekolah Vokasi IPB Gunung Gede Bogor" class="w-full aspect-[16/10] object-cover border-b border-rule dark:border-night-rule">
                <div class="p-6 space-y-3 text-sm">
                    <h3 class="font-serif font-bold text-lg text-ink dark:text-night-ink">Lokasi Perkuliahan</h3>
                    <p class="text-ink-muted dark:text-night-muted leading-relaxed">
                        <strong class="text-ink dark:text-night-ink">Bogor:</strong> Jl. Raya Pajajaran, Kota Bogor, Jawa Barat 16128
                    </p>
                    <p class="text-ink-muted dark:text-night-muted leading-relaxed">
                        <strong class="text-ink dark:text-night-ink">Sukabumi:</strong> Jl. Sarasa No. 45, Babakan, Kec. Cibeureum, Kota Sukabumi, Jawa Barat 43142
                    </p>
                    <div class="pt-3 border-t border-rule dark:border-night-rule">
                        <a href="{{ route('kontak') }}" class="font-semibold text-ipb dark:text-[#8FB0FF] hover:underline underline-offset-4">Tanyakan lewat halaman Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
