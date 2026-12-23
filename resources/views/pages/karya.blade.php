@extends('layouts.app')

@section('title', 'Karya Mahasiswa - TRPL SV IPB')
@section('description', 'Katalog karya mahasiswa D4 TRPL Sekolah Vokasi IPB tervalidasi meliputi aplikasi web, mobile, IoT, gim, dan kecerdasan buatan.')

@section('hero')
<x-page-header
    title="Karya Mahasiswa"
    subtitle="Arsip proyek perangkat lunak, aplikasi, sistem IoT, dan desain yang telah divalidasi."
    :code="sprintf('%02d HASIL', $karya->total())">
    <x-slot:actions>
        <x-button :href="route('unggah')" variant="primary">
            <x-icon name="upload" class="w-4 h-4" />
            <span>Ajukan Karya Baru</span>
        </x-button>
    </x-slot:actions>
</x-page-header>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">

    {{-- Form Pencarian & Filter Server-Side (SEO & Pagination Akurat) --}}
    <form action="{{ route('karya.public') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 pb-8 border-b border-rule dark:border-night-rule">
        <div class="md:col-span-6">
            <label for="karya-search" class="block text-xs font-mono text-ink-muted dark:text-night-muted mb-1.5">Cari judul, tim, atau deskripsi</label>
            <div class="relative">
                <x-icon name="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted dark:text-night-muted pointer-events-none" />
                <input id="karya-search"
                       type="search"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Ketik kata kunci karya..."
                       class="w-full min-h-[44px] pl-10 pr-4 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
            </div>
        </div>

        <div class="md:col-span-4">
            <label for="karya-kategori" class="block text-xs font-mono text-ink-muted dark:text-night-muted mb-1.5">Kategori</label>
            <select id="karya-kategori"
                    name="kategori"
                    class="w-full min-h-[44px] px-3 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                <option value="">Semua kategori</option>
                @foreach($categories as $kat)
                    <option value="{{ $kat->name }}" {{ $kategori === $kat->name ? 'selected' : '' }}>{{ $kat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2 flex items-end gap-2">
            <button type="submit" class="flex-1 min-h-[44px] px-4 bg-ink text-white dark:bg-night-ink dark:text-ink text-sm font-semibold rounded-sm hover:opacity-90">
                Terapkan
            </button>
            @if($search !== '' || $kategori !== '')
                <a href="{{ route('karya.public') }}" class="min-h-[44px] px-3 inline-flex items-center justify-center border border-rule dark:border-night-rule bg-white dark:bg-night-surface text-sm text-ink-muted hover:text-ink dark:text-night-muted dark:hover:text-night-ink rounded-sm" aria-label="Reset filter karya">
                    <x-icon name="rotate" class="w-4 h-4" />
                </a>
            @endif
        </div>
    </form>

    {{-- Chip Filter Kategori Cepat --}}
    <div class="py-5 flex flex-wrap gap-2">
        <a href="{{ route('karya.public', array_filter(['search' => $search])) }}"
           class="px-3.5 min-h-[38px] inline-flex items-center text-xs font-medium border rounded-sm transition-colors {{ $kategori === '' ? 'bg-ink text-white border-ink dark:bg-night-ink dark:text-ink dark:border-night-ink' : 'bg-white text-ink-muted border-rule hover:border-ink hover:text-ink dark:bg-night-surface dark:text-night-muted dark:border-night-rule' }}">
            Semua
        </a>
        @foreach($categories as $kat)
            <a href="{{ route('karya.public', array_filter(['kategori' => $kat->name, 'search' => $search])) }}"
               class="px-3.5 min-h-[38px] inline-flex items-center text-xs font-medium border rounded-sm transition-colors {{ $kategori === $kat->name ? 'bg-ink text-white border-ink dark:bg-night-ink dark:text-ink dark:border-night-ink' : 'bg-white text-ink-muted border-rule hover:border-ink hover:text-ink dark:bg-night-surface dark:text-night-muted dark:border-night-rule' }}">
                {{ $kat->name }}
            </a>
        @endforeach
    </div>

    {{-- Grid Karya --}}
    @if($karya->isEmpty())
        <x-empty-state
            title="Tidak ada karya yang ditemukan"
            :description="($search !== '' || $kategori !== '') ? 'Coba kata kunci atau kategori berbeda.' : 'Belum ada karya mahasiswa yang dipublikasikan.'"
            icon="folder"
            :actionHref="($search !== '' || $kategori !== '') ? route('karya.public') : route('unggah')"
            :actionLabel="($search !== '' || $kategori !== '') ? 'Reset Filter' : 'Ajukan Karya'" />
    @else
        @php
            $tones = [
                ['outer' => 'bg-ipb-deep', 'inner' => 'bg-ipb'],
                ['outer' => 'bg-sv-deep', 'inner' => 'bg-sv'],
                ['outer' => 'bg-ocean-deep', 'inner' => 'bg-ocean'],
                ['outer' => 'bg-[#1D2736]', 'inner' => 'bg-[#2C3B50]'],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
            @foreach($karya as $idx => $k)
                @php
                    $tone = $tones[$idx % count($tones)];
                    $hasPreview = $k->preview_karya && is_file(public_path('storage/' . $k->preview_karya));
                    $avgRating = $k->reviews->avg('rating') ?? 0;
                    $revCount = $k->reviews->count();
                @endphp
                <article class="{{ $tone['outer'] }} rounded-[24px] flex flex-col overflow-hidden group transition-transform duration-200 hover:-translate-y-1">
                    <a href="{{ route('karya.public.show', $k->id) }}" class="{{ $tone['inner'] }} rounded-[22px] aspect-[16/10] overflow-hidden flex flex-col justify-between p-6">
                        @if($hasPreview)
                            <img src="{{ asset('storage/' . $k->preview_karya) }}"
                                 width="480"
                                 height="300"
                                 loading="lazy"
                                 alt="{{ $k->judul }}"
                                 class="w-full h-full object-cover rounded-[14px]">
                        @else
                            <div class="flex items-center justify-between gap-2 font-mono text-xs text-white/80 tabular">
                                <span>#{{ sprintf('%02d', $karya->firstItem() + $idx) }}</span>
                                <span>{{ $k->tahun }}</span>
                            </div>
                            <div>
                                <p class="font-display font-extrabold text-2xl text-white leading-tight">{{ $k->kategori }}</p>
                                <p class="font-mono text-[11px] text-white/75 mt-1.5">Pratinjau gambar belum diunggah</p>
                            </div>
                        @endif
                    </a>

                    <div class="px-6 py-5 flex-1 flex flex-col text-white">
                        <h2 class="font-display font-bold text-lg text-white leading-snug">
                            <a href="{{ route('karya.public.show', $k->id) }}" class="hover:underline underline-offset-4">
                                {{ $k->judul }}
                            </a>
                        </h2>
                        <p class="text-sm text-white/75 mt-1">{{ $k->tim_pembuat }}</p>

                        <div class="mt-auto pt-4 flex items-center justify-between gap-3 text-xs">
                            <span class="inline-flex items-center gap-1 font-mono text-white/80 tabular">
                                <x-icon name="star-filled" class="w-3.5 h-3.5 text-[#FCD34D]" />
                                {{ number_format($avgRating, 1) }} ({{ $revCount }})
                            </span>
                            <a href="{{ route('karya.public.show', $k->id) }}" class="inline-flex items-center px-3.5 min-h-[34px] rounded-full bg-white/15 hover:bg-white/25 font-bold text-white transition-colors">
                                Lihat rincian
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $karya->links() }}
        </div>
    @endif
</div>
@endsection
