@extends('layouts.app')

@section('title', 'Agenda Akademik & Kegiatan - TRPL SV IPB')
@section('description', 'Jadwal seminar, kuliah tamu, lokakarya, pameran karya, dan kegiatan Program Studi D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB.')

@section('hero')
<x-page-header
    title="Agenda"
    subtitle="Jadwal seminar, kuliah tamu, lokakarya, pameran karya, dan kegiatan program studi."
    code="KALENDER PRODI" />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
    @if($agendas->isEmpty())
        <x-empty-state
            title="Belum ada jadwal agenda terverifikasi"
            description="[PERLU DIISI] Jadwal resmi seminar, kuliah tamu, dan kegiatan program studi akan ditampilkan di halaman ini setelah dimasukkan oleh pengelola."
            icon="calendar"
            :actionHref="route('berita.user')"
            actionLabel="Lihat Berita & Kegiatan" />

        <div class="mt-8 bg-white dark:bg-night-surface border border-rule dark:border-night-rule overflow-x-auto">
            <table class="data-table w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-5 py-3.5 w-36">Tanggal</th>
                        <th class="px-5 py-3.5">Kegiatan</th>
                        <th class="px-5 py-3.5 w-48">Lokasi / Tautan</th>
                        <th class="px-5 py-3.5 w-32 text-right">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">[PERLU DIISI]</td>
                        <td class="px-5 py-4 text-sm text-ink-muted dark:text-night-muted">Contoh struktur jadwal (belum ada agenda aktif).</td>
                        <td class="px-5 py-4 text-sm text-ink-muted dark:text-night-muted">-</td>
                        <td class="px-5 py-4 text-right font-mono text-xs text-ink-muted dark:text-night-muted">Menunggu data</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="divide-y divide-rule dark:divide-night-rule border-y border-rule dark:border-night-rule bg-white dark:bg-night-surface px-5">
            @foreach($agendas as $agenda)
                <article class="py-5 grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-3 font-mono text-xs text-ink-muted dark:text-night-muted">{{ $agenda->tanggal }}</div>
                    <div class="md:col-span-9">
                        <h2 class="font-serif font-bold text-lg text-ink dark:text-night-ink">{{ $agenda->judul }}</h2>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
