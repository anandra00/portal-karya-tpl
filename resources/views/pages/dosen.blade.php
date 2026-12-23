@extends('layouts.app')

@section('title', 'Direktori Dosen - TRPL SV IPB')
@section('description', 'Direktori dosen Program Studi D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB University lengkap dengan filter nama dan bidang riset.')

@section('hero')
<x-page-header
    title="Direktori Dosen"
    subtitle="Cari pengajar berdasarkan nama atau bidang riset."
    :code="sprintf('%02d DOSEN TERDATA', count($dosens))" />
@endsection

@section('content')
@php
    $dosenRows = $dosens->map(function ($d) {
        $fotoUrl = null;
        if ($d->foto && is_file(public_path('storage/' . $d->foto))) {
            $fotoUrl = asset('storage/' . $d->foto);
        } elseif ($d->foto) {
            $dosenStem = \Illuminate\Support\Str::slug(pathinfo(basename($d->foto), PATHINFO_FILENAME));
            if (is_file(public_path('images/dosen-' . $dosenStem . '.webp'))) {
                $fotoUrl = asset('images/dosen-' . $dosenStem . '.webp');
            } elseif (is_file(public_path('images/' . basename($d->foto)))) {
                $fotoUrl = asset('images/' . rawurlencode(basename($d->foto)));
            }
        }

        $initials = collect(explode(' ', preg_replace('/[^A-Za-z\s]/', '', $d->nama)))
            ->filter(fn ($w) => strlen($w) > 1 && !in_array(strtolower($w), ['dr', 'dra', 'ir', 'prof', 'ss', 'msi', 'mkom', 'mt', 'mds', 'ma', 'skom', 'sst']))
            ->take(2)
            ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
            ->implode('') ?: 'DS';

        return [
            'id' => $d->id,
            'nama' => $d->nama,
            'prodi' => $d->prodi,
            'research_interest' => (string) ($d->research_interest ?? ''),
            'tags' => collect(explode(',', (string) ($d->research_interest ?? '')))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->values()
                ->all(),
            'fotoUrl' => $fotoUrl,
            'initials' => $initials,
        ];
    })->values();
@endphp

<script type="application/json" id="dosen-rows-data">@json($dosenRows)</script>
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16"
     x-data="{
         query: '',
         topic: '',
         items: JSON.parse(document.getElementById('dosen-rows-data').textContent || '[]'),
         get filtered() {
             const q = this.query.toLowerCase().trim();
             const t = this.topic.toLowerCase().trim();
             return this.items.filter((d) => {
                 const matchQ = !q ||
                     d.nama.toLowerCase().includes(q) ||
                     d.prodi.toLowerCase().includes(q) ||
                     d.research_interest.toLowerCase().includes(q);
                 const matchT = !t || d.tags.some((tag) => tag.toLowerCase() === t);
                 return matchQ && matchT;
             });
         },
         reset() {
             this.query = '';
             this.topic = '';
         }
     }">

    {{-- Bilah Cari & Filter Topik --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pb-8 border-b border-rule dark:border-night-rule">
        <div class="md:col-span-6">
            <label for="dosen-search" class="block text-xs font-mono text-ink-muted dark:text-night-muted mb-1.5">Cari nama atau bidang riset</label>
            <div class="relative">
                <x-icon name="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted dark:text-night-muted pointer-events-none" />
                <input id="dosen-search"
                       type="search"
                       x-model="query"
                       placeholder="Misalnya: keamanan, UI/UX, machine learning..."
                       class="w-full min-h-[44px] pl-10 pr-4 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink placeholder:text-ink-muted/70 focus:border-ipb focus:ring-ipb">
            </div>
        </div>

        <div class="md:col-span-4">
            <label for="dosen-topic" class="block text-xs font-mono text-ink-muted dark:text-night-muted mb-1.5">Bidang keahlian</label>
            <select id="dosen-topic"
                    x-model="topic"
                    class="w-full min-h-[44px] px-3 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                <option value="">Semua bidang</option>
                @foreach($interests as $interest)
                    <option value="{{ $interest }}">{{ $interest }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2 flex items-end">
            <button type="button"
                    @click="reset()"
                    x-show="query || topic"
                    x-cloak
                    class="w-full min-h-[44px] px-4 border border-rule dark:border-night-rule bg-white dark:bg-night-surface text-sm font-medium text-ink dark:text-night-ink hover:border-ink rounded-sm">
                Reset filter
            </button>
        </div>
    </div>

    <div class="py-4 text-xs font-mono text-ink-muted dark:text-night-muted tabular">
        Menampilkan <span x-text="filtered.length"></span> dari {{ count($dosens) }} dosen.
    </div>

    {{-- Direktori Baris (Mudah Dipindai) --}}
    <div x-show="filtered.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <template x-for="dosen in filtered" :key="dosen.id">
            <article class="rounded-[24px] bg-soft dark:bg-night-surface border border-rule dark:border-night-rule p-5 flex items-start gap-4 hover:border-ipb transition-colors">
                <div class="w-20 h-24 rounded-2xl bg-white dark:bg-night-canvas border border-rule dark:border-night-rule overflow-hidden shrink-0">
                    <template x-if="dosen.fotoUrl">
                        <img :src="dosen.fotoUrl" :alt="'Foto ' + dosen.nama" width="209" height="243" loading="lazy" class="w-full h-full object-cover object-top">
                    </template>
                    <template x-if="!dosen.fotoUrl">
                        <div class="w-full h-full flex items-center justify-center font-display font-extrabold text-lg text-ink dark:text-night-ink" x-text="dosen.initials"></div>
                    </template>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="font-display font-bold text-base text-ink dark:text-night-ink leading-snug" x-text="dosen.nama"></h2>
                    <p class="text-xs text-ink-muted dark:text-night-muted mt-0.5" x-text="dosen.prodi"></p>
                    <div class="flex flex-wrap gap-1.5 mt-3">
                        <template x-if="dosen.tags.length === 0">
                            <span class="text-xs text-ink-muted dark:text-night-muted">Bidang riset belum dicantumkan</span>
                        </template>
                        <template x-for="tag in dosen.tags" :key="tag">
                            <button type="button"
                                    @click="topic = tag"
                                    class="px-2.5 py-1 text-[11px] font-medium rounded-full bg-white dark:bg-night-canvas border border-rule dark:border-night-rule text-ink dark:text-night-ink hover:border-sv hover:text-sv transition-colors"
                                    x-text="tag"></button>
                        </template>
                    </div>
                </div>
            </article>
        </template>
    </div>

    <div x-show="filtered.length === 0" x-cloak class="mt-4">
        <x-empty-state
            title="Tidak ada dosen yang cocok"
            description="Coba kata kunci lain atau hapus filter bidang keahlian."
            icon="users" />
        <div class="text-center mt-4">
            <x-button type="button" variant="secondary" @click="reset()">Tampilkan Semua Dosen</x-button>
        </div>
    </div>

    <p class="mt-8 text-xs text-ink-muted dark:text-night-muted">
        Catatan: Alamat email akademik, NIP, dan tautan publikasi (Google Scholar/SINTA) akan ditampilkan setelah pembaruan direktori program studi.
    </p>
</div>
@endsection
