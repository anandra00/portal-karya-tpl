@extends('layouts.app')

@section('title', 'Program Studi Teknologi Rekayasa Perangkat Lunak - Sekolah Vokasi IPB')
@section('description', 'Portal resmi D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB (Akreditasi Unggul LAM INFOKOM hingga 2030): kurikulum, dosen, karya mahasiswa, dan berita.')

@section('content')
{{-- 1. HERO FULL-BLEED DENGAN LEMBARAN BIRU MELENGKUNG DI BAWAH (TANPA MENUTUPI TUGU IPB) --}}
<section class="relative bg-go-dark overflow-hidden">
    <div class="relative h-[250px] sm:h-[360px] lg:h-[455px] xl:h-[465px] min-[1800px]:h-[540px] bg-go-slate">
        <img src="{{ asset('images/gunung-gede.webp') }}"
             width="1280"
             height="854"
             fetchpriority="high"
             alt="Gedung dan air mancur Kampus Gunung Gede Sekolah Vokasi IPB University"
             class="absolute inset-0 w-full h-full object-cover object-[50%_46%]">
        {{-- Scrim atas halus agar 3 logo kontras, bagian tengah foto dan tugu IPB tetap cerah utuh --}}
        <div class="absolute inset-x-0 top-0 h-32 sm:h-36 bg-gradient-to-b from-[#101820]/70 via-[#101820]/30 to-transparent" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#101820]/45 to-transparent" aria-hidden="true"></div>

        {{-- Lockup 3 Logo Resmi Transparan dengan bingkai kontras tipis --}}
        <div class="relative z-10 max-w-7xl w-full mx-auto px-5 sm:px-6 lg:px-8 pt-5 sm:pt-7">
            <div class="inline-flex items-center gap-3 sm:gap-5">
                <img src="{{ asset('images/logo_IPB3.png') }}"
                     width="56"
                     height="56"
                     alt="Logo IPB University"
                     class="h-10 sm:h-12 lg:h-14 w-auto object-contain logo-circle-rim">
                <span class="h-7 sm:h-9 w-px bg-white/40" aria-hidden="true"></span>
                <img src="{{ asset('images/logosv.png') }}"
                     width="38"
                     height="56"
                     alt="Logo Sekolah Vokasi IPB University"
                     class="h-10 sm:h-12 lg:h-14 w-auto object-contain logo-sv-rim">
                <span class="h-7 sm:h-9 w-px bg-white/40" aria-hidden="true"></span>
                <img src="{{ asset('images/logotpl.png') }}"
                     width="56"
                     height="56"
                     alt="Logo Program Studi TRPL"
                     class="h-10 sm:h-12 lg:h-14 w-auto object-contain logo-circle-rim">
            </div>
        </div>
    </div>

    {{-- Lembaran Judul Biru Melengkung Penuh di Bawah Foto (muat utuh 1 layar laptop) --}}
    <div class="relative z-10 -mt-8 sm:-mt-10 bg-ipb text-white rounded-t-[32px] sm:rounded-t-[52px] lg:rounded-t-[72px]">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-6 sm:py-7 lg:py-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="min-w-0">
                <p class="font-mono text-xs sm:text-sm text-white/85 mb-1.5">
                    Program Sarjana Terapan (D4) · Sekolah Vokasi IPB
                </p>
                <h1 class="font-display font-extrabold text-[1.75rem] sm:text-3xl lg:text-[2.45rem] leading-[1.1] tracking-[-0.03em] text-white">
                    Teknologi Rekayasa Perangkat Lunak
                </h1>
            </div>
            <div class="flex flex-wrap items-center gap-4 shrink-0">
                <x-button :href="route('karya.public')" variant="white">
                    <span>Telusuri Karya Mahasiswa</span>
                </x-button>
                <a href="{{ route('pendaftaran') }}" class="min-h-[44px] inline-flex items-center text-sm font-bold text-white underline underline-offset-4 decoration-2 hover:text-white/80 whitespace-nowrap">
                    Panduan Pendaftaran
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 2. PITA MISI & POSISI (SOLID #101820) --}}
<section class="bg-go-dark text-white">
    <div class="max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 pt-16 pb-14 md:pt-24 md:pb-20 text-center">
        <h2 class="font-display font-extrabold text-2xl sm:text-4xl lg:text-[2.75rem] leading-[1.15] tracking-[-0.025em] text-white">
            Rekayasa perangkat lunak terapan, dari analisis hingga produk nyata
        </h2>
        <p class="mt-5 text-base sm:text-lg text-white/75 leading-relaxed max-w-2xl mx-auto">
            Pendidikan vokasi 8 semester dengan praktik basis data, keamanan, komputasi awan, Enrichment Course di semester 6, dan Immersive Program di semester 7.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <x-button :href="route('matakuliah.user')" variant="primary">
                Lihat Kurikulum 8 Semester
            </x-button>
            <x-button :href="route('tentang')" variant="outline-light">
                Profil Prodi
            </x-button>
        </div>
    </div>

    {{-- Transisi Lembaran Melengkung ke Area Terang --}}
    <div class="h-10 md:h-16 bg-paper dark:bg-night-canvas sheet-top -mb-px" aria-hidden="true"></div>
</section>

{{-- 3. AREA TERANG: DATA NYATA PORTAL + TAHAP KURIKULUM + DOSEN + BERITA --}}
<div class="bg-paper dark:bg-night-canvas">

    {{-- 3A. Data Nyata Portal (4 Blok Warna Bulat, angka 100% dari DB) --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8 pb-14 md:pt-12 md:pb-20">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-ink dark:text-night-ink tracking-[-0.03em]">
                Data Portal Saat Ini
            </h2>
            <p class="mt-3 text-base text-ink-muted dark:text-night-muted">
                Seluruh angka ditarik langsung dari basis data aplikasi TRPL Sekolah Vokasi IPB.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-[28px] bg-ipb-soft text-go-dark p-7 sm:p-8 flex flex-col justify-between min-h-[190px]">
                <span class="font-mono text-xs font-medium text-ipb">01 / KURIKULUM</span>
                <div class="mt-6">
                    <p class="font-display font-extrabold text-5xl tabular tracking-[-0.03em]">{{ $matkuls_count }}</p>
                    <p class="text-sm font-semibold mt-2 text-go-dark/80">Mata kuliah di katalog</p>
                </div>
            </div>

            <div class="rounded-[28px] bg-ipb text-white p-7 sm:p-8 flex flex-col justify-between min-h-[190px]">
                <span class="font-mono text-xs font-medium text-white/75">02 / DURASI</span>
                <div class="mt-6">
                    <p class="font-display font-extrabold text-5xl tabular tracking-[-0.03em]">08</p>
                    <p class="text-sm font-semibold mt-2 text-white/85">Semester D4 vokasi</p>
                </div>
            </div>

            <div class="rounded-[28px] bg-sv-soft text-go-dark p-7 sm:p-8 flex flex-col justify-between min-h-[190px]">
                <span class="font-mono text-xs font-medium text-sv">03 / PENGAJAR</span>
                <div class="mt-6">
                    <p class="font-display font-extrabold text-5xl tabular tracking-[-0.03em]">{{ sprintf('%02d', $dosens_count) }}</p>
                    <p class="text-sm font-semibold mt-2 text-go-dark/80">Dosen terdata</p>
                </div>
            </div>

            <div class="rounded-[28px] bg-go-dark dark:bg-[#1B2636] text-white border border-transparent dark:border-white/15 p-7 sm:p-8 flex flex-col justify-between min-h-[190px]">
                <span class="font-mono text-xs font-medium text-[#F472B6]">04 / ARSIP</span>
                <div class="mt-6">
                    <p class="font-display font-extrabold text-5xl tabular tracking-[-0.03em]">{{ sprintf('%02d', $karyas_count) }}</p>
                    <p class="text-sm font-semibold mt-2 text-white/80">Karya terpublikasi</p>
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-2xl bg-soft dark:bg-night-surface border border-rule dark:border-night-rule px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-ink dark:text-night-ink">
                <span class="font-bold">Akreditasi Unggul</span>
                <span class="text-ink-muted dark:text-night-muted">LAM INFOKOM, berlaku hingga 2030</span>
                <span class="hidden md:inline text-rule dark:text-night-rule">|</span>
                <span class="text-ink-muted dark:text-night-muted">Lab: CB Pemrograman, CB K70, &amp; lainnya</span>
            </div>
            <a href="{{ route('tentang') }}" class="font-semibold text-ipb dark:text-[#8FB0FF] hover:underline underline-offset-4 shrink-0">Lihat mitra &amp; profil</a>
        </div>
    </section>

    {{-- 3B. Empat Tahap Kurikulum (Grid Terbuka Tanpa Kotak Berat) --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-ink dark:text-night-ink tracking-[-0.03em]">
                    Empat Tahap Pembelajaran
                </h2>
                <p class="mt-2 text-base text-ink-muted dark:text-night-muted">
                    Susunan nyata mata kuliah dari fondasi pemrograman hingga proyek akhir.
                </p>
            </div>
            <x-button :href="route('matakuliah.user')" variant="secondary">Buka Tabel 8 Semester</x-button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <a href="{{ route('matakuliah.user', ['sem' => 1]) }}" class="group block">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-ipb-soft text-ipb font-mono text-xs font-medium">S01-S02</span>
                <h3 class="font-display font-bold text-xl text-ink dark:text-night-ink mt-4 group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">Fondasi &amp; Web Dasar</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">Berpikir komputasional, dasar pemrograman, logika informatika, algoritma &amp; struktur data, serta perancangan web.</p>
            </a>

            <a href="{{ route('matakuliah.user', ['sem' => 3]) }}" class="group block">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-ipb-soft text-ipb font-mono text-xs font-medium">S03-S04</span>
                <h3 class="font-display font-bold text-xl text-ink dark:text-night-ink mt-4 group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">Rekayasa &amp; Sistem</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">Rekayasa kebutuhan, basis data, keamanan perangkat lunak, PBO, pemrograman web &amp; mobile, dan komputasi awan.</p>
            </a>

            <a href="{{ route('matakuliah.user', ['sem' => 5]) }}" class="group block">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-sv text-white font-mono text-xs font-medium">S05-S06</span>
                <h3 class="font-display font-bold text-xl text-ink dark:text-night-ink mt-4 group-hover:text-sv dark:group-hover:text-sv-dark">Jaminan Mutu &amp; Enrichment</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">Pengujian PL, manajemen proyek TI, big data, SIG, serta Enrichment Course 22 SKS praktik.</p>
            </a>

            <a href="{{ route('matakuliah.user', ['sem' => 7]) }}" class="group block">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-go-dark text-white dark:bg-white dark:text-go-dark font-mono text-xs font-medium">S07-S08</span>
                <h3 class="font-display font-bold text-xl text-ink dark:text-night-ink mt-4 group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">Immersive &amp; Proyek Akhir</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">Immersive Program 14 SKS, work plan, seminar, dan penyusunan laporan proyek akhir.</p>
            </a>
        </div>
    </section>

    {{-- 3C. Pengajar & Bidang Riset (Kartu Foto Membulat) --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-ink dark:text-night-ink tracking-[-0.03em]">
                    Pengajar &amp; Bidang Riset
                </h2>
                <p class="mt-2 text-base text-ink-muted dark:text-night-muted">
                    Sebagian dosen yang tercatat dalam direktori program studi.
                </p>
            </div>
            <x-button :href="route('homepage.dosen')" variant="secondary">Direktori Lengkap</x-button>
        </div>

        @if($dosensPreview->isEmpty())
            <x-empty-state title="Data dosen belum tersedia" icon="users" />
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($dosensPreview as $dosen)
                    @php
                        $fotoExists = $dosen->foto && is_file(public_path('storage/' . $dosen->foto));
                        $dosenStem = $dosen->foto ? \Illuminate\Support\Str::slug(pathinfo(basename($dosen->foto), PATHINFO_FILENAME)) : null;
                        $webpFallback = $dosenStem ? 'images/dosen-' . $dosenStem . '.webp' : null;
                        $hasWebpImg = $webpFallback && is_file(public_path($webpFallback));
                        $publicImgFallback = $dosen->foto ? 'images/' . basename($dosen->foto) : null;
                        $hasFallbackImg = $publicImgFallback && is_file(public_path($publicImgFallback));
                        $initials = collect(explode(' ', preg_replace('/[^A-Za-z\s]/', '', $dosen->nama)))
                            ->filter(fn ($w) => strlen($w) > 1 && !in_array(strtolower($w), ['dr', 'dra', 'ir', 'prof', 'ss', 'msi', 'mkom', 'mt', 'mds', 'ma', 'skom', 'sst']))
                            ->take(2)
                            ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                            ->implode('') ?: 'DS';
                    @endphp
                    <a href="{{ route('homepage.dosen') }}" class="group block">
                        <div class="aspect-square rounded-[28px] bg-soft dark:bg-night-surface overflow-hidden border border-rule dark:border-night-rule">
                            @if($fotoExists)
                                <img src="{{ asset('storage/' . $dosen->foto) }}" width="284" height="284" loading="lazy" alt="Foto {{ $dosen->nama }}" class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition-transform duration-300">
                            @elseif($hasWebpImg)
                                <img src="{{ asset($webpFallback) }}" width="209" height="243" loading="lazy" alt="Foto {{ $dosen->nama }}" class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition-transform duration-300">
                            @elseif($hasFallbackImg)
                                <img src="{{ asset('images/' . rawurlencode(basename($dosen->foto))) }}" width="209" height="243" loading="lazy" alt="Foto {{ $dosen->nama }}" class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-display text-4xl font-extrabold text-ink dark:text-night-ink">
                                    {{ $initials }}
                                </div>
                            @endif
                        </div>
                        <h3 class="font-display font-bold text-base text-ink dark:text-night-ink mt-4 leading-snug group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">
                            {{ $dosen->nama }}
                        </h3>
                        @if($dosen->research_interest)
                            <p class="text-sm text-ink-muted dark:text-night-muted mt-1 leading-relaxed">{{ $dosen->research_interest }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 3D. Berita & Pengumuman (Daftar Editorial) --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8 pb-16 md:pt-12 md:pb-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 register-heading mb-4">
            <div>
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-ink dark:text-night-ink tracking-[-0.03em]">
                    Berita &amp; Pengumuman
                </h2>
                <p class="mt-2 text-base text-ink-muted dark:text-night-muted">
                    Catatan kegiatan dan pembaruan terbaru dari program studi.
                </p>
            </div>
            <x-button :href="route('berita.user')" variant="secondary">Semua Berita</x-button>
        </div>

        @if($beritas->isEmpty())
            <x-empty-state
                title="Belum ada berita diterbitkan"
                description="Informasi kegiatan program studi akan muncul di halaman ini."
                icon="book" />
        @else
            <div class="divide-y divide-rule dark:divide-night-rule">
                @foreach($beritas as $berita)
                    @php
                        $tgl = $berita->tanggal_publikasi ?? $berita->created_at;
                    @endphp
                    <article class="py-6 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-start group">
                        <div class="md:col-span-3 font-mono text-xs text-ink-muted dark:text-night-muted tabular pt-1">
                            {{ $tgl ? \Carbon\Carbon::parse($tgl)->translatedFormat('d F Y') : '-' }}
                        </div>
                        <div class="md:col-span-7">
                            <h3 class="font-display font-bold text-xl text-ink dark:text-night-ink leading-snug">
                                <a href="{{ route('berita.show', $berita->id) }}" class="group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">
                                    {{ $berita->judul }}
                                </a>
                            </h3>
                            <p class="text-sm text-ink-muted dark:text-night-muted mt-2 leading-relaxed">
                                {{ Str::limit(strip_tags($berita->isi), 165) }}
                            </p>
                        </div>
                        <div class="md:col-span-2 md:text-right pt-1">
                            <a href="{{ route('berita.show', $berita->id) }}" class="inline-flex items-center px-4 min-h-[38px] rounded-full border border-rule dark:border-night-rule text-xs font-bold text-ink dark:text-night-ink hover:border-ink hover:bg-soft dark:hover:bg-night-surface transition-colors">
                                Baca
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Akses Cepat Agenda, Dokumen, FAQ --}}
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('agenda') }}" class="rounded-2xl bg-soft dark:bg-night-surface border border-rule dark:border-night-rule p-6 hover:border-ipb transition-colors group">
                <span class="font-mono text-xs text-sv dark:text-sv-dark font-medium">01 · Agenda</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-1.5 group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">Jadwal Kegiatan</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-1">Lihat daftar agenda mendatang program studi.</p>
            </a>
            <a href="{{ route('dokumen') }}" class="rounded-2xl bg-soft dark:bg-night-surface border border-rule dark:border-night-rule p-6 hover:border-ipb transition-colors group">
                <span class="font-mono text-xs text-sv dark:text-sv-dark font-medium">02 · Dokumen</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-1.5 group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">Tabel Unduhan Akademik</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-1">Pedoman, RPS, dan formulir perkuliahan.</p>
            </a>
            <a href="{{ route('faq') }}" class="rounded-2xl bg-soft dark:bg-night-surface border border-rule dark:border-night-rule p-6 hover:border-ipb transition-colors group">
                <span class="font-mono text-xs text-sv dark:text-sv-dark font-medium">03 · FAQ</span>
                <h3 class="font-display font-bold text-lg text-ink dark:text-night-ink mt-1.5 group-hover:text-ipb dark:group-hover:text-[#8FB0FF]">Pertanyaan Umum</h3>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-1">Ringkasan seputar D4 TRPL dan unggah karya.</p>
            </a>
        </div>
    </section>
</div>

{{-- 4. BAND KARYA MAHASISWA: KARTU TWO-TONE BERTINGKAT DI #101820 (REFERENSI GOJEK) --}}
<section class="bg-go-dark text-white py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-[2.75rem] leading-[1.12] tracking-[-0.03em] text-white">
                Karya Mahasiswa Terpublikasi
            </h2>
            <p class="mt-3 text-base text-white/75">
                Proyek perangkat lunak, IoT, dan desain yang telah melalui kurasi pengelola portal.
            </p>
        </div>

        @if($karyas->isEmpty())
            <div class="rounded-[24px] bg-go-slate border border-white/15 p-10 text-center">
                <p class="text-white/80 text-base">Belum ada karya yang dipublikasikan.</p>
                <div class="mt-5">
                    <x-button :href="route('unggah')" variant="primary">Ajukan Karya Pertama</x-button>
                </div>
            </div>
        @else
            @php
                $tones = [
                    ['outer' => 'bg-ipb-deep', 'inner' => 'bg-ipb'],
                    ['outer' => 'bg-sv-deep', 'inner' => 'bg-sv'],
                    ['outer' => 'bg-ocean-deep', 'inner' => 'bg-ocean'],
                    ['outer' => 'bg-[#1D2736]', 'inner' => 'bg-[#2C3B50]'],
                ];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($karyas as $idx => $item)
                    @php
                        $tone = $tones[$idx % count($tones)];
                        $hasImg = $item->preview_karya && is_file(public_path('storage/' . $item->preview_karya));
                    @endphp
                    <a href="{{ route('karya.public.show', $item->id) }}"
                       class="{{ $tone['outer'] }} rounded-[24px] flex flex-col overflow-hidden group transition-transform duration-200 hover:-translate-y-1">
                        <div class="{{ $tone['inner'] }} rounded-[22px] aspect-[4/3] overflow-hidden flex flex-col justify-between p-5">
                            @if($hasImg)
                                <img src="{{ asset('storage/' . $item->preview_karya) }}"
                                     width="320"
                                     height="240"
                                     loading="lazy"
                                     alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover rounded-[14px]">
                            @else
                                <div class="flex items-center justify-between gap-2 font-mono text-xs text-white/85 tabular">
                                    <span>#{{ sprintf('%02d', $idx + 1) }}</span>
                                    <span>{{ $item->tahun }}</span>
                                </div>
                                <div>
                                    <p class="font-display font-extrabold text-2xl text-white leading-tight">{{ $item->kategori }}</p>
                                    <p class="font-mono text-[11px] text-white/75 mt-1.5">Pratinjau gambar belum diunggah</p>
                                </div>
                            @endif
                        </div>
                        <div class="px-5 py-4">
                            <h3 class="font-display font-bold text-base text-white leading-snug truncate group-hover:underline underline-offset-4">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-xs text-white/75 mt-1 truncate">{{ $item->tim_pembuat }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-12 flex flex-wrap items-center justify-center gap-3">
            <x-button :href="route('karya.public')" variant="primary">Lihat Semua Karya</x-button>
            <x-button :href="route('unggah')" variant="outline-light">Unggah Karya</x-button>
        </div>
    </div>
</section>

{{-- 5. PITA PENUTUP PENDAFTARAN & KONTAK (#182430, REFERENSI GOJEK SECTION-12) --}}
<section class="bg-go-slate text-white border-t border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-16 md:py-20 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="max-w-2xl">
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white leading-[1.12] tracking-[-0.03em]">
                Siap kuliah di D4 TRPL atau berkolaborasi dengan kami?
            </h2>
            <p class="mt-4 text-base text-white/75 leading-relaxed">
                Pelajari alur penerimaan resmi melalui Admisi IPB University atau hubungi pengelola program studi untuk kerja sama industri dan informasi akademik.
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <x-button :href="route('pendaftaran')" variant="white">Info Pendaftaran</x-button>
            <x-button :href="route('kontak')" variant="outline-light">Hubungi Prodi</x-button>
        </div>
    </div>
</section>
@endsection
