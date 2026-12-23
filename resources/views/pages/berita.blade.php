@extends('layouts.app')

@section('title', $berita->judul . ' - Berita TRPL SV IPB')
@section('description', Str::limit(strip_tags($berita->isi), 150))

@section('meta')
    <meta property="og:title" content="{{ $berita->judul }} - Berita TRPL IPB">
    <meta property="og:description" content="{{ Str::limit(strip_tags($berita->isi), 150) }}">
    <meta property="og:image" content="{{ ($berita->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($berita->gambar)) ? asset('storage/' . $berita->gambar) : asset('images/og-trpl.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
@endsection

@php
    $tgl = $berita->tanggal_publikasi ?? $berita->created_at;
    $hasImg = $berita->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($berita->gambar);
@endphp

@section('hero')
<x-page-header
    :title="$berita->judul"
    :subtitle="'Oleh ' . ($berita->user->name ?? 'Redaksi TRPL')"
    :code="$tgl ? \Carbon\Carbon::parse($tgl)->translatedFormat('d F Y') : ''"
    :backHref="route('berita.user')"
    backLabel="Kembali ke Daftar Berita" />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <article class="lg:col-span-8 bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-10">
            @if($hasImg)
                <div class="mb-8 border border-rule dark:border-night-rule overflow-hidden">
                    <img src="{{ asset('storage/' . $berita->gambar) }}" width="800" height="480" alt="{{ $berita->judul }}" class="w-full max-h-[480px] object-cover">
                </div>
            @endif

            <div class="editorial-body text-base sm:text-[1.0625rem] text-ink dark:text-night-ink leading-relaxed">
                {!! nl2br(e($berita->isi)) !!}
            </div>

            <div class="mt-10 pt-6 border-t border-rule dark:border-night-rule flex flex-wrap items-center justify-between gap-4" x-data="{ copied: false }">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-mono text-ink-muted dark:text-night-muted mr-1">Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text={{ rawurlencode($berita->judul . ' - ' . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-3 inline-flex items-center border border-rule dark:border-night-rule text-xs font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">WhatsApp</a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-3 inline-flex items-center border border-rule dark:border-night-rule text-xs font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">Facebook</a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($berita->judul) }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-3 inline-flex items-center border border-rule dark:border-night-rule text-xs font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">X</a>
                    <button type="button"
                            data-copy-url="{{ url()->current() }}"
                            @click="navigator.clipboard?.writeText($el.dataset.copyUrl).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                            class="min-h-[40px] px-3 inline-flex items-center gap-1.5 border border-rule dark:border-night-rule text-xs font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">
                        <x-icon name="copy" class="w-3.5 h-3.5" />
                        <span x-text="copied ? 'Disalin' : 'Salin tautan'"></span>
                    </button>
                </div>

                <a href="{{ route('berita.user') }}" class="text-sm font-semibold text-ipb dark:text-[#8FB0FF] hover:underline underline-offset-4">Semua berita</a>
            </div>
        </article>

        <aside class="lg:col-span-4 space-y-4">
            <h2 class="font-mono text-xs uppercase tracking-[0.06em] text-ink-muted dark:text-night-muted pb-2 border-b border-ink dark:border-night-rule">Berita Lainnya</h2>
            @forelse($beritaLain ?? [] as $lain)
                <div class="py-3 border-b border-rule dark:border-night-rule">
                    <p class="font-mono text-[11px] text-ink-muted dark:text-night-muted tabular">
                        {{ ($lain->tanggal_publikasi ?? $lain->created_at) ? \Carbon\Carbon::parse($lain->tanggal_publikasi ?? $lain->created_at)->translatedFormat('d F Y') : '-' }}
                    </p>
                    <h3 class="font-serif font-semibold text-base text-ink dark:text-night-ink mt-1 leading-snug">
                        <a href="{{ route('berita.show', $lain->id) }}" class="hover:text-ipb dark:hover:text-[#8FB0FF]">{{ $lain->judul }}</a>
                    </h3>
                </div>
            @empty
                <p class="text-sm text-ink-muted dark:text-night-muted">Belum ada artikel lain.</p>
            @endforelse
        </aside>
    </div>
</div>
@endsection
