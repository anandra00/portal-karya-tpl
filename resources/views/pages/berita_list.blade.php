@extends('layouts.app')

@section('title', 'Berita & Kegiatan - TRPL SV IPB')
@section('description', 'Arsip berita, pengumuman akademik, prestasi mahasiswa, dan kegiatan Program Studi D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB.')

@section('hero')
<x-page-header
    title="Berita & Kegiatan"
    subtitle="Arsip kabar terbaru, prestasi, dan kegiatan Program Studi TRPL Sekolah Vokasi IPB."
    :code="sprintf('%02d ARTIKEL', $berita->total())" />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
    <form action="{{ route('berita.user') }}" method="GET" class="flex flex-col sm:flex-row gap-3 pb-8 border-b border-rule dark:border-night-rule">
        <div class="relative flex-1 max-w-lg">
            <label for="news-search" class="sr-only">Cari berita</label>
            <x-icon name="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted dark:text-night-muted pointer-events-none" />
            <input id="news-search"
                   type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari judul atau isi berita..."
                   class="w-full min-h-[44px] pl-10 pr-4 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
        </div>
        <button type="submit" class="min-h-[44px] px-5 bg-ink text-white dark:bg-night-ink dark:text-ink text-sm font-semibold rounded-sm hover:opacity-90">
            Cari Berita
        </button>
        @if($search !== '')
            <a href="{{ route('berita.user') }}" class="min-h-[44px] px-4 inline-flex items-center justify-center border border-rule dark:border-night-rule bg-white dark:bg-night-surface text-sm text-ink-muted hover:text-ink rounded-sm">Reset</a>
        @endif
    </form>

    @if($berita->isEmpty())
        <div class="mt-8">
            <x-empty-state
                title="Tidak ada berita ditemukan"
                :description="$search !== '' ? 'Tidak ada artikel yang cocok dengan kata kunci tersebut.' : 'Belum ada berita yang diterbitkan saat ini.'"
                icon="book"
                :actionHref="$search !== '' ? route('berita.user') : null"
                :actionLabel="$search !== '' ? 'Lihat Semua Berita' : null" />
        </div>
    @else
        <div class="divide-y divide-rule dark:divide-night-rule border-b border-rule dark:border-night-rule">
            @foreach($berita as $item)
                @php
                    $tgl = $item->tanggal_publikasi ?? $item->created_at;
                    $hasImg = $item->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->gambar);
                @endphp
                <article class="py-7 grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-8 items-start group">
                    <div class="md:col-span-2 font-mono text-xs text-ink-muted dark:text-night-muted tabular pt-1">
                        {{ $tgl ? \Carbon\Carbon::parse($tgl)->translatedFormat('d F Y') : '-' }}
                    </div>

                    <div class="md:col-span-7">
                        <h2 class="font-serif font-bold text-xl sm:text-2xl text-ink dark:text-night-ink leading-snug">
                            <a href="{{ route('berita.show', $item->id) }}" class="group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">
                                {{ $item->judul }}
                            </a>
                        </h2>
                        <p class="text-sm text-ink-muted dark:text-night-muted mt-2.5 leading-relaxed">
                            {{ $item->excerpt }}
                        </p>
                        <div class="mt-3 flex items-center gap-4 text-xs">
                            <span class="font-mono text-ink-muted dark:text-night-muted">Oleh {{ $item->user->name ?? 'Redaksi TRPL' }}</span>
                            <a href="{{ route('berita.show', $item->id) }}" class="inline-flex items-center gap-1 font-semibold text-ipb dark:text-[#8FB0FF] hover:underline underline-offset-4">
                                <span>Baca selengkapnya</span>
                                <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        @if($hasImg)
                            <a href="{{ route('berita.show', $item->id) }}" class="block aspect-[16/10] overflow-hidden border border-rule dark:border-night-rule bg-paper dark:bg-night-canvas">
                                <img src="{{ asset('storage/' . $item->gambar) }}" width="400" height="250" alt="{{ $item->judul }}" class="w-full h-full object-cover" loading="lazy">
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $berita->links() }}
        </div>
    @endif
</div>
@endsection
