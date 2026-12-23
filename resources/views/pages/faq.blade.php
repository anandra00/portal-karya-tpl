@extends('layouts.app')

@section('title', 'Pertanyaan Umum - TRPL SV IPB')
@section('description', 'Jawaban ringkas seputar Program Studi D4 TRPL Sekolah Vokasi IPB, perbedaan dengan S1, serta syarat unggah karya mahasiswa di portal.')

@section('hero')
<x-page-header
    title="Pertanyaan Umum"
    subtitle="Jawaban ringkas seputar program studi dan penggunaan portal karya." />
@endsection

@section('content')
@php
    $faqs = [
        [
            'q' => 'Apa itu Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL)?',
            'a' => 'TRPL adalah program studi vokasi (D4/Sarjana Terapan) di Sekolah Vokasi IPB University yang fokus pada pengembangan perangkat lunak, mulai dari analisis kebutuhan, desain, implementasi, pengujian, hingga pemeliharaan.',
        ],
        [
            'q' => 'Apa perbedaan D4 TRPL dengan program studi S1 Ilmu Komputer atau Informatika?',
            'a' => 'D4 TRPL menekankan porsi praktik dan penerapan langsung rekayasa perangkat lunak untuk menghasilkan solusi siap pakai, termasuk program Enrichment Course dan Immersive Program. Program S1 umumnya lebih banyak menitikberatkan teori fundamental dan riset.',
        ],
        [
            'q' => 'Siapa yang dapat mengunggah karya ke portal ini?',
            'a' => 'Mahasiswa yang masuk menggunakan email resmi @apps.ipb.ac.id serta pengelola portal (admin dan superadmin). Setiap pengajuan akan diperiksa terlebih dahulu sebelum tayang di halaman Karya Mahasiswa.',
        ],
        [
            'q' => 'Apakah dokumen atau tautan karya mahasiswa dapat diunduh?',
            'a' => 'Ketersediaan berkas PDF dan tautan demo bergantung pada apa yang disertakan oleh tim pembuat saat mengunggah karya. Periksa tombol unduh atau tautan eksternal pada masing-masing halaman rincian karya.',
        ],
    ];
@endphp

<script type="application/json" id="faq-items-data">@json($faqs)</script>
<div class="max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16"
     x-data="{
         openIdx: 0,
         query: '',
         items: JSON.parse(document.getElementById('faq-items-data').textContent || '[]'),
         get filtered() {
             const q = this.query.toLowerCase().trim();
             if (!q) return this.items;
             return this.items.filter((i) => i.q.toLowerCase().includes(q) || i.a.toLowerCase().includes(q));
         }
     }">

    <div class="mb-8 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <label for="faq-search" class="sr-only">Cari pertanyaan</label>
            <x-icon name="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted dark:text-night-muted pointer-events-none" />
            <input id="faq-search" type="search" x-model="query" placeholder="Cari pertanyaan..." class="w-full min-h-[44px] pl-10 pr-4 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
        </div>
        <button type="button" x-show="query" x-cloak @click="query = ''" class="min-h-[44px] px-4 border border-rule dark:border-night-rule bg-white dark:bg-night-surface text-sm font-medium text-ink dark:text-night-ink rounded-sm">Reset</button>
    </div>

    <div x-show="filtered.length > 0" class="border-t border-rule dark:border-night-rule divide-y divide-rule dark:divide-night-rule bg-white dark:bg-night-surface border-x border-b">
        <template x-for="(item, idx) in filtered" :key="item.q">
            <div>
                <button type="button"
                        @click="openIdx = openIdx === idx ? null : idx"
                        :aria-expanded="(openIdx === idx).toString()"
                        :aria-controls="'faq-ans-' + idx"
                        class="w-full px-5 sm:px-6 py-5 text-left flex items-start justify-between gap-4 hover:bg-paper/60 dark:hover:bg-night-canvas/50">
                    <span class="flex items-start gap-4">
                        <span class="font-mono text-xs text-sv dark:text-sv-dark pt-1 tabular shrink-0" x-text="'0' + (idx + 1)"></span>
                        <span class="font-serif font-semibold text-lg text-ink dark:text-night-ink leading-snug" x-text="item.q"></span>
                    </span>
                    <x-icon name="chevron-down" class="w-4 h-4 mt-1.5 text-ink-muted dark:text-night-muted shrink-0 transition-transform" x-bind:class="openIdx === idx ? 'rotate-180' : ''" />
                </button>
                <div :id="'faq-ans-' + idx" x-show="openIdx === idx" x-collapse x-cloak class="px-5 sm:px-6 pb-5 pl-12 sm:pl-14 text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
                    <p x-text="item.a"></p>
                </div>
            </div>
        </template>
    </div>

    <div x-show="filtered.length === 0" x-cloak class="mt-6">
        <x-empty-state title="Tidak ada pertanyaan yang cocok" description="Coba gunakan kata kunci berbeda atau kirim pertanyaan langsung melalui halaman Kontak." icon="search" :actionHref="route('kontak')" actionLabel="Hubungi Prodi" />
    </div>

    <div class="mt-10 p-6 border border-rule dark:border-night-rule bg-white dark:bg-night-surface flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-ink-muted dark:text-night-muted">Belum menemukan jawaban yang dicari?</p>
        <x-button :href="route('kontak')" variant="secondary">Buka Halaman Kontak</x-button>
    </div>
</div>
@endsection
