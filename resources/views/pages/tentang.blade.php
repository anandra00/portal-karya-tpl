@extends('layouts.app')

@section('title', 'Profil Program Studi - TRPL SV IPB')
@section('description', 'Profil D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB: akreditasi Unggul LAM INFOKOM hingga 2030, laboratorium, mitra industri, visi, dan misi.')

@section('hero')
<x-page-header
    title="Profil Program Studi"
    subtitle="Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University."
    code="D4 · SV IPB" />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16 space-y-16">

    {{-- Ringkasan & Foto Bersih --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-6 space-y-5">
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-ink dark:text-night-ink">Gambaran Singkat</h2>
            <p class="text-base text-ink-muted dark:text-night-muted leading-relaxed">
                {{ $profil->deskripsi ?? 'Program Studi Sarjana Terapan (D4) Teknologi Rekayasa Perangkat Lunak di Sekolah Vokasi IPB University berfokus pada praktik pengembangan perangkat lunak dari analisis kebutuhan hingga pengujian dan pemeliharaan.' }}
            </p>
            <div class="border border-rule dark:border-night-rule bg-white dark:bg-night-surface divide-y divide-rule dark:divide-night-rule text-sm">
                <div class="px-4 py-3 grid grid-cols-3 gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Jenjang</span>
                    <span class="col-span-2 font-medium text-ink dark:text-night-ink">Sarjana Terapan (D4), 8 Semester</span>
                </div>
                <div class="px-4 py-3 grid grid-cols-3 gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Status Akreditasi</span>
                    <span class="col-span-2 font-semibold text-ink dark:text-night-ink">Unggul (LAM INFOKOM, berlaku hingga 2030)</span>
                </div>
                <div class="px-4 py-3 grid grid-cols-3 gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Kampus</span>
                    <span class="col-span-2 font-medium text-ink dark:text-night-ink">Sekolah Vokasi IPB, Bogor &amp; Sukabumi</span>
                </div>
                <div class="px-4 py-3 grid grid-cols-3 gap-4">
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted">Laboratorium</span>
                    <span class="col-span-2 font-medium text-ink dark:text-night-ink">CB Pemrograman, CB K70, dan beberapa laboratorium komputer lainnya.</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 space-y-6">
            <figure class="border border-rule dark:border-night-rule bg-white dark:bg-night-surface overflow-hidden">
                <img src="{{ asset('images/hero-trpl.webp') }}"
                     width="1043"
                     height="554"
                     alt="Mahasiswa Program Studi Teknologi Rekayasa Perangkat Lunak di koridor kampus Sekolah Vokasi IPB"
                     class="w-full h-auto aspect-[16/10] object-cover object-top">
                <figcaption class="px-4 py-2.5 text-xs font-mono text-ink-muted dark:text-night-muted border-t border-rule dark:border-night-rule">
                    Dokumentasi mahasiswa TRPL Sekolah Vokasi IPB University
                </figcaption>
            </figure>

            @if(!empty($profil->video) || !empty($hasDefaultVideo))
                @php
                    $videoSrc = null;
                    if (!empty($profil->video) && \Illuminate\Support\Facades\Storage::disk('public')->exists('video/' . basename($profil->video))) {
                        $videoSrc = asset('storage/video/' . basename($profil->video));
                    } elseif (!empty($hasDefaultVideo)) {
                        $videoSrc = asset('videos/TEKNOLOGI REKAYASA PERANGKAT LUNAK - Video Profil 2025 (1).mp4');
                    }
                @endphp
                @if($videoSrc)
                    <div class="border border-rule dark:border-night-rule bg-white dark:bg-night-surface">
                        <div class="px-4 py-2.5 border-b border-rule dark:border-night-rule flex items-center justify-between text-xs font-mono text-ink-muted dark:text-night-muted">
                            <span>Video Profil 2025</span>
                            <span>MP4</span>
                        </div>
                        <video controls preload="none" poster="{{ asset('images/gunung-gede.webp') }}" class="w-full aspect-video bg-ink">
                            <source src="{{ $videoSrc }}" type="video/mp4">
                            Peramban Anda tidak mendukung pemutaran video HTML5.
                        </video>
                    </div>
                @endif
            @endif
        </div>
    </section>

    {{-- Mitra Industri & Kolaborasi --}}
    <section class="pt-8 border-t border-rule dark:border-night-rule space-y-6">
        <div class="max-w-2xl">
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-ink dark:text-night-ink">Mitra Industri &amp; Kolaborasi</h2>
            <p class="mt-2 text-sm sm:text-base text-ink-muted dark:text-night-muted leading-relaxed">
                Jejaring kerja sama industri, riset, dan program lintas negara di lingkungan Sekolah Vokasi IPB University.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <article class="rounded-2xl bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6">
                <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">01 · TEFA Kopi</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-2">PT Inti Gravfarm Indonesia</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                    Mitra strategis pengembangan TEFA Kopi pada rantai pasok kopi arabika hulu-hilir hingga pemasaran bersama petani.
                </p>
            </article>

            <article class="rounded-2xl bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6">
                <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">02 · Kolaborasi SV IPB</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-2">PT Minamas Gemilang (Sime Darby)</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                    Kerja sama dengan Prodi Teknologi dan Manajemen Produksi Perkebunan (TMP), termasuk skema beasiswa dan pembelajaran ganda (BEST Program).
                </p>
            </article>

            <article class="rounded-2xl bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6">
                <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">03 · Riset &amp; Hilirisasi</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-2">BRIN (Badan Riset dan Inovasi Nasional)</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                    Kolaborasi penguatan talenta riset dosen, pendanaan, dan hilirisasi inovasi agar lebih siap diserap industri.
                </p>
            </article>

            <article class="rounded-2xl bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6">
                <span class="font-mono text-xs text-ipb dark:text-[#8FB0FF]">04 · Program Lintas Negara</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-2">Mitra E-Commerce &amp; Teknologi</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                    Program pelatihan AI dan cross-border e-commerce bersama Alibaba.com Indonesia, JD Logistics Indonesia, People AI Global LTD, serta institusi pendidikan luar negeri (politeknik di Tiongkok).
                </p>
            </article>
        </div>
    </section>

    {{-- Visi, Misi, Capaian (Tab Aksesibel) --}}
    <section x-data="{ tab: 'visi' }" class="pt-4 border-t border-rule dark:border-night-rule">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <h2 class="font-serif font-bold text-2xl sm:text-3xl text-ink dark:text-night-ink">Visi, Misi &amp; Capaian</h2>
            <div role="tablist" aria-label="Pilih informasi profil prodi" class="flex flex-wrap gap-1 border border-rule dark:border-night-rule bg-white dark:bg-night-surface p-1">
                @foreach(['visi' => 'Visi', 'misi' => 'Misi', 'capaian' => 'Capaian'] as $key => $label)
                    <button type="button"
                            role="tab"
                            id="tab-{{ $key }}"
                            aria-controls="panel-{{ $key }}"
                            :aria-selected="(tab === '{{ $key }}').toString()"
                            @click="tab = '{{ $key }}'"
                            :class="tab === '{{ $key }}' ? 'bg-ink text-white dark:bg-night-ink dark:text-ink' : 'text-ink-muted dark:text-night-muted hover:text-ink dark:hover:text-night-ink'"
                            class="px-5 min-h-[40px] text-sm font-semibold rounded-sm transition-colors">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        @php
            $defaultVisi = 'Menjadi program studi terdepan dan unggul di Indonesia dalam melahirkan tenaga profesional bergelar Sarjana Terapan di bidang rekayasa perangkat lunak yang ikut mendorong penerapan teknologi pertanian, kelautan, dan biosains tropika hingga tahun 2030.';
            $defaultMisi = [
                'Pendidikan terapan' => 'Menyelenggarakan kuliah vokasi bermutu untuk mencetak lulusan terampil rekayasa perangkat lunak yang selaras dengan kebutuhan industri serta sektor pertanian secara luas.',
                'Riset terapan' => 'Mengembangkan penelitian rekayasa perangkat lunak yang mengikuti perkembangan teknologi dan berkontribusi pada pertanian, kelautan, serta biosains tropika.',
                'Pengabdian masyarakat' => 'Menyalurkan hasil pembelajaran dan riset terapan ke masyarakat luas.',
            ];
            $rawVisi = trim((string) ($profil->visi ?? ''));
            $isOldDummyVisi = $rawVisi === '' || $rawVisi === 'Menjadi program studi unggul di bidang rekayasa perangkat lunak.';
            $displayVisi = $isOldDummyVisi ? $defaultVisi : $rawVisi;

            $rawMisi = trim((string) ($profil->misi ?? ''));
            $isOldDummyMisi = $rawMisi === '' || $rawMisi === 'Menyelenggarakan pendidikan, penelitian, dan pengabdian di bidang rekayasa perangkat lunak yang relevan dengan kebutuhan industri.';
        @endphp

        <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8">
            <div role="tabpanel" id="panel-visi" aria-labelledby="tab-visi" x-show="tab === 'visi'">
                <h3 class="font-display font-bold text-base text-ink dark:text-night-ink mb-3">Visi Program Studi</h3>
                <p class="text-base text-ink-muted dark:text-night-muted leading-relaxed max-w-3xl">
                    {{ $displayVisi }}
                </p>
            </div>

            <div role="tabpanel" id="panel-misi" aria-labelledby="tab-misi" x-show="tab === 'misi'" x-cloak>
                <h3 class="font-display font-bold text-base text-ink dark:text-night-ink mb-3">Misi Program Studi</h3>
                @if($isOldDummyMisi)
                    <ul class="space-y-3 text-base text-ink-muted dark:text-night-muted leading-relaxed max-w-3xl list-disc list-inside">
                        @foreach($defaultMisi as $label => $desc)
                            <li><strong class="text-ink dark:text-night-ink">{{ $label }}:</strong> {{ $desc }}</li>
                        @endforeach
                    </ul>
                @else
                    <div class="editorial-body text-base text-ink-muted dark:text-night-muted max-w-3xl">
                        {!! nl2br(e($rawMisi)) !!}
                    </div>
                @endif
            </div>

            <div role="tabpanel" id="panel-capaian" aria-labelledby="tab-capaian" x-show="tab === 'capaian'" x-cloak>
                <h3 class="font-display font-bold text-base text-ink dark:text-night-ink mb-3">Capaian Pembelajaran</h3>
                <div class="editorial-body text-base text-ink-muted dark:text-night-muted max-w-3xl">
                    {!! nl2br(e($profil->capaian ?? 'Lulusan mampu merancang, membangun, menguji, dan mengelola sistem perangkat lunak terapan.')) !!}
                </div>
            </div>
        </div>
    </section>

    {{-- Pengembang Portal (bersih tanpa gambar eksternal terblokir CSP) --}}
    <section class="pt-8 border-t border-rule dark:border-night-rule">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-4">
                <h2 class="font-serif font-bold text-2xl text-ink dark:text-night-ink">Pengembang Portal</h2>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                    Keterangan tim teknis pengembang aplikasi portal karya program studi.
                </p>
            </div>
            <div class="md:col-span-8 bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 flex flex-col sm:flex-row gap-6 items-start">
                <div class="w-16 h-16 shrink-0 bg-ink text-white flex items-center justify-center font-serif font-bold text-xl border-b-4 border-sv" aria-hidden="true">
                    AD
                </div>
                <div class="min-w-0">
                    <h3 class="font-sans font-bold text-lg text-ink dark:text-night-ink">Anandra Dandi Anugrah</h3>
                    <p class="text-sm text-ink-muted dark:text-night-muted">Mahasiswa TRPL Sekolah Vokasi IPB · Pengembang Utama Portal</p>
                    <p class="text-sm text-ink-muted dark:text-night-muted mt-3 leading-relaxed">
                        Merancang fondasi aplikasi modular monolith berbasis Laravel 12, PHP 8.2+, Tailwind CSS, Alpine.js, dan REST API publik untuk katalog karya mahasiswa serta manajemen akademik.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-4 text-sm font-medium">
                        <a href="https://github.com/anandra00" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-ipb dark:text-[#8FB0FF] hover:underline underline-offset-4">
                            <x-icon name="external" class="w-4 h-4" />
                            <span>GitHub</span>
                        </a>
                        <a href="mailto:anandra00@apps.ipb.ac.id" class="inline-flex items-center gap-1.5 text-ipb dark:text-[#8FB0FF] hover:underline underline-offset-4">
                            <x-icon name="mail" class="w-4 h-4" />
                            <span>anandra00@apps.ipb.ac.id</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
