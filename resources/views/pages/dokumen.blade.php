@extends('layouts.app')

@section('title', 'Dokumen Akademik - TRPL SV IPB')
@section('description', 'Daftar pedoman akademik, RPS, panduan magang, dan template laporan proyek akhir Program Studi D4 TRPL Sekolah Vokasi IPB University.')

@section('hero')
<x-page-header
    title="Dokumen & Unduhan"
    subtitle="Tabel arsip pedoman akademik, template laporan, formulir magang, dan berkas resmi program studi."
    code="ARSIP UNDUHAN" />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule overflow-x-auto">
        <table class="data-table w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="px-5 sm:px-6 py-3.5 w-28">Kode</th>
                    <th class="px-5 sm:px-6 py-3.5">Nama Dokumen</th>
                    <th class="px-5 sm:px-6 py-3.5 w-40">Kategori</th>
                    <th class="px-5 sm:px-6 py-3.5 w-28">Format</th>
                    <th class="px-5 sm:px-6 py-3.5 w-36 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumens as $doc)
                    <tr>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ipb dark:text-[#8FB0FF]">{{ $doc->kode }}</td>
                        <td class="px-5 sm:px-6 py-4 text-sm font-medium text-ink dark:text-night-ink">{{ $doc->judul }}</td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink-muted dark:text-night-muted">{{ $doc->kategori }}</td>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">{{ $doc->format }}</td>
                        <td class="px-5 sm:px-6 py-4 text-right">
                            <a href="{{ $doc->url }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ipb dark:text-[#8FB0FF] hover:underline">
                                <x-icon name="download" class="w-4 h-4" />
                                <span>Unduh</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">DOC-01</td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink dark:text-night-ink">Buku Pedoman Akademik TRPL SV IPB <span class="font-mono text-xs text-sv dark:text-sv-dark ml-1">[PERLU DIISI]</span></td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink-muted dark:text-night-muted">Akademik</td>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">PDF</td>
                        <td class="px-5 sm:px-6 py-4 text-right text-xs font-mono text-ink-muted dark:text-night-muted">Belum diunggah</td>
                    </tr>
                    <tr>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">DOC-02</td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink dark:text-night-ink">Rencana Pembelajaran Semester (RPS) <span class="font-mono text-xs text-sv dark:text-sv-dark ml-1">[PERLU DIISI]</span></td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink-muted dark:text-night-muted">Kurikulum</td>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">PDF</td>
                        <td class="px-5 sm:px-6 py-4 text-right text-xs font-mono text-ink-muted dark:text-night-muted">Belum diunggah</td>
                    </tr>
                    <tr>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">DOC-03</td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink dark:text-night-ink">Panduan Enrichment Course &amp; Immersive Program <span class="font-mono text-xs text-sv dark:text-sv-dark ml-1">[PERLU DIISI]</span></td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink-muted dark:text-night-muted">Magang / MBKM</td>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">PDF</td>
                        <td class="px-5 sm:px-6 py-4 text-right text-xs font-mono text-ink-muted dark:text-night-muted">Belum diunggah</td>
                    </tr>
                    <tr>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">DOC-04</td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink dark:text-night-ink">Template Laporan Proyek Akhir <span class="font-mono text-xs text-sv dark:text-sv-dark ml-1">[PERLU DIISI]</span></td>
                        <td class="px-5 sm:px-6 py-4 text-sm text-ink-muted dark:text-night-muted">Proyek Akhir</td>
                        <td class="px-5 sm:px-6 py-4 font-mono text-xs text-ink-muted dark:text-night-muted">DOCX / PDF</td>
                        <td class="px-5 sm:px-6 py-4 text-right text-xs font-mono text-ink-muted dark:text-night-muted">Belum diunggah</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm text-ink-muted dark:text-night-muted">
        <p>Tautan unduhan aktif akan ditambahkan setelah berkas resmi diserahkan oleh pengelola program studi.</p>
        <x-button :href="route('kontak')" variant="secondary">Minta Dokumen via Kontak</x-button>
    </div>
</div>
@endsection
