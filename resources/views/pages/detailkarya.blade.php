@extends('layouts.app')

@section('title', $karya->judul . ' - Karya Mahasiswa TRPL SV IPB')
@section('description', Str::limit(strip_tags($karya->deskripsi), 150))

@section('meta')
    <meta property="og:title" content="{{ $karya->judul }} - Karya Mahasiswa TRPL IPB">
    <meta property="og:description" content="{{ Str::limit(strip_tags($karya->deskripsi), 150) }}">
    <meta property="og:image" content="{{ ($karya->preview_karya && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->preview_karya)) ? asset('storage/' . $karya->preview_karya) : asset('images/og-trpl.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
@endsection

@section('hero')
<x-page-header
    :title="$karya->judul"
    :subtitle="'Oleh ' . $karya->tim_pembuat"
    :code="$karya->kategori . ' · ' . $karya->tahun"
    :backHref="route('karya.public')"
    backLabel="Kembali ke Karya Mahasiswa" />
@endsection

@section('content')
@php
    $hasPreview = $karya->preview_karya && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->preview_karya);
    $hasPdf = $karya->file_karya && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->file_karya);
    $avgRating = $review->avg('rating') ?? 0;
    $reviewCount = $review->count();
@endphp

<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16" x-data="{ lightboxOpen: false }" @keydown.escape.window="lightboxOpen = false">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

        {{-- Kolom Utama Studi Kasus --}}
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule overflow-hidden">
                @if($hasPreview)
                    <button type="button" @click="lightboxOpen = true" class="block w-full text-left group relative" aria-label="Perbesar tangkapan layar karya">
                        <img src="{{ asset('storage/' . $karya->preview_karya) }}"
                             width="800"
                             height="450"
                             alt="Tangkapan layar {{ $karya->judul }}"
                             class="w-full max-h-[540px] object-cover">
                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-3 py-1.5 bg-ink/85 text-white text-xs font-mono">
                            <x-icon name="fullscreen" class="w-3.5 h-3.5" />
                            <span>Perbesar</span>
                        </span>
                    </button>
                @else
                    <div class="aspect-[16/9] bg-ink text-white flex flex-col items-start justify-end p-8">
                        <span class="font-mono text-xs text-[#E34D8C]">Pratinjau gambar belum tersedia</span>
                        <p class="font-serif font-bold text-2xl mt-2">{{ $karya->judul }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8">
                <h2 class="font-serif font-bold text-2xl text-ink dark:text-night-ink pb-3 border-b border-rule dark:border-night-rule mb-5">Ringkasan Proyek</h2>
                <div class="editorial-body text-base text-ink-muted dark:text-night-muted">
                    {!! nl2br(e($karya->deskripsi)) !!}
                </div>

                <div class="mt-8 pt-6 border-t border-rule dark:border-night-rule flex flex-wrap gap-3">
                    @if($safeExternalUrl)
                        <x-button :href="$safeExternalUrl" variant="primary" target="_blank" rel="noopener noreferrer">
                            <span>Buka Tautan Karya</span>
                            <x-icon name="external" class="w-4 h-4" />
                        </x-button>
                    @endif
                    @if($hasPdf)
                        <x-button :href="asset('storage/' . $karya->file_karya)" variant="secondary" target="_blank" rel="noopener noreferrer">
                            <x-icon name="file-pdf" class="w-4 h-4" />
                            <span>Unduh Dokumen PDF</span>
                        </x-button>
                    @endif
                </div>
            </div>

            {{-- Daftar Ulasan --}}
            <section class="pt-4">
                <div class="flex items-baseline justify-between pb-3 register-heading mb-6">
                    <h2 class="font-serif font-bold text-2xl text-ink dark:text-night-ink">Ulasan ({{ $reviewCount }})</h2>
                    <span class="font-mono text-sm text-ink-muted dark:text-night-muted tabular">
                        Rata-rata {{ number_format($avgRating, 1) }} / 5.0
                    </span>
                </div>

                @forelse($review as $r)
                    @php
                        $rName = $r->user->name ?? 'Pengguna';
                        $rInit = strtoupper(substr($rName, 0, 1));
                    @endphp
                    <article class="py-5 border-b border-rule dark:border-night-rule flex gap-4">
                        <div class="w-10 h-10 shrink-0 bg-ink text-white flex items-center justify-center font-mono text-sm font-medium rounded-sm" aria-hidden="true">
                            {{ $rInit }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="font-sans font-semibold text-sm text-ink dark:text-night-ink">{{ $rName }}</h3>
                                    <p class="font-mono text-[11px] text-ink-muted dark:text-night-muted">{{ $r->created_at ? $r->created_at->diffForHumans() : '' }}</p>
                                </div>
                                <div class="inline-flex items-center gap-0.5 text-[#B54708] dark:text-[#FBBF24]" aria-label="Rating {{ $r->rating }} dari 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <x-icon :name="$i <= $r->rating ? 'star-filled' : 'star'" class="w-3.5 h-3.5 {{ $i <= $r->rating ? '' : 'text-rule dark:text-night-rule' }}" />
                                    @endfor
                                </div>
                            </div>
                            @if($r->comment)
                                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">{{ $r->comment }}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <x-empty-state title="Belum ada ulasan" description="Ulasan pertama membantu pengembang memperbaiki karya ini." icon="message" />
                @endforelse
            </section>
        </div>

        {{-- Sidebar Metadata & Form Ulasan --}}
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule divide-y divide-rule dark:divide-night-rule text-sm">
                <div class="px-5 py-3.5 flex justify-between gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Tim Pembuat</span>
                    <span class="font-medium text-ink dark:text-night-ink text-right">{{ $karya->tim_pembuat }}</span>
                </div>
                <div class="px-5 py-3.5 flex justify-between gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Kategori</span>
                    <span class="font-medium text-ink dark:text-night-ink text-right">{{ $karya->kategori }}</span>
                </div>
                <div class="px-5 py-3.5 flex justify-between gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Tahun</span>
                    <span class="font-mono font-medium text-ink dark:text-night-ink tabular">{{ $karya->tahun }}</span>
                </div>
                <div class="px-5 py-3.5 flex justify-between gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Penilaian</span>
                    <span class="font-mono font-medium text-ink dark:text-night-ink tabular">{{ number_format($avgRating, 1) }} ({{ $reviewCount }})</span>
                </div>
            </div>

            {{-- Form Ulasan (Aksesibel Keyboard) --}}
            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-5">
                <h2 class="font-serif font-bold text-lg text-ink dark:text-night-ink">Tulis Ulasan</h2>
                @auth
                    <form action="{{ route('review.store') }}" method="POST" class="mt-4 space-y-4" x-data="{ rating: {{ (int) old('rating', 5) }} }">
                        @csrf
                        <input type="hidden" name="karya_id" value="{{ $karya->id }}">
                        <input type="hidden" name="rating" :value="rating">

                        <div>
                            <span class="block text-xs font-mono text-ink-muted dark:text-night-muted mb-2">Rating</span>
                            <div role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang" class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button"
                                            role="radio"
                                            aria-label="{{ $i }} bintang"
                                            :aria-checked="(rating === {{ $i }}).toString()"
                                            @click="rating = {{ $i }}"
                                            class="w-10 h-10 inline-flex items-center justify-center border border-rule dark:border-night-rule rounded-sm hover:border-ink">
                                        <x-icon name="star-filled" class="w-4 h-4" x-bind:class="rating >= {{ $i }} ? 'text-[#B54708] dark:text-[#FBBF24]' : 'text-rule dark:text-night-rule'" />
                                    </button>
                                @endfor
                                <span class="ml-2 font-mono text-xs text-ink-muted dark:text-night-muted tabular" x-text="rating + '/5'"></span>
                            </div>
                        </div>

                        <div>
                            <label for="comment" class="block text-xs font-mono text-ink-muted dark:text-night-muted mb-1.5">Komentar (opsional)</label>
                            <textarea id="comment" name="comment" rows="3" placeholder="Tulis masukan teknis atau apresiasi..." class="w-full px-3 py-2.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">{{ old('comment') }}</textarea>
                        </div>

                        <x-button type="submit" variant="primary" class="w-full">Kirim Ulasan</x-button>
                    </form>
                @else
                    <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                        Masuk terlebih dahulu untuk memberi rating dan komentar pada karya ini.
                    </p>
                    <x-button :href="route('login')" variant="secondary" class="w-full mt-4">Masuk untuk Mengulas</x-button>
                @endauth
            </div>

            {{-- Bagikan Tautan --}}
            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-5" x-data="{ copied: false }">
                <h2 class="font-serif font-bold text-lg text-ink dark:text-night-ink">Bagikan</h2>
                <div class="mt-4 space-y-2">
                    <button type="button"
                            data-copy-url="{{ url()->current() }}"
                            @click="navigator.clipboard?.writeText($el.dataset.copyUrl).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                            class="w-full min-h-[44px] px-4 inline-flex items-center justify-between border border-rule dark:border-night-rule bg-paper dark:bg-night-canvas text-sm font-medium text-ink dark:text-night-ink hover:border-ink rounded-sm">
                        <span x-text="copied ? 'Tautan disalin' : 'Salin tautan karya'"></span>
                        <x-icon name="copy" class="w-4 h-4" />
                    </button>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ rawurlencode($karya->judul . ' - ' . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="min-h-[42px] inline-flex items-center justify-center border border-rule dark:border-night-rule text-xs font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">WhatsApp</a>
                        <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($karya->judul) }}" target="_blank" rel="noopener noreferrer" class="min-h-[42px] inline-flex items-center justify-center border border-rule dark:border-night-rule text-xs font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">Telegram</a>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- Lightbox Modal --}}
    @if($hasPreview)
        <div x-show="lightboxOpen"
             x-cloak
             role="dialog"
             aria-modal="true"
             aria-label="Pratinjau penuh {{ $karya->judul }}"
             @click="lightboxOpen = false"
             class="fixed inset-0 z-50 bg-black/85 p-4 flex items-center justify-center">
            <div class="relative max-w-5xl w-full" @click.stop>
                <button type="button" @click="lightboxOpen = false" aria-label="Tutup pratinjau gambar" class="absolute -top-12 right-0 w-10 h-10 inline-flex items-center justify-center bg-white text-ink rounded-sm">
                    <x-icon name="close" class="w-5 h-5" />
                </button>
                <img src="{{ asset('storage/' . $karya->preview_karya) }}" alt="Tangkapan layar penuh {{ $karya->judul }}" class="w-full max-h-[82vh] object-contain bg-ink">
            </div>
        </div>
    @endif
</div>
@endsection
