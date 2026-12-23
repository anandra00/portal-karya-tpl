<footer id="kontak" class="bg-go-dark text-white mt-auto">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-16 pb-12">
        {{-- Baris Atas: 3 Logo Resmi Transparan (Kampus, Fakultas, Prodi) tanpa kotak latar --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-12 border-b border-white/15">
            <div class="flex flex-wrap items-center gap-5 sm:gap-6">
                <img src="{{ asset('images/logo_IPB3.png') }}"
                     alt="Logo IPB University"
                     width="64"
                     height="64"
                     loading="lazy"
                     class="h-14 sm:h-16 w-auto object-contain logo-circle-rim">
                <span class="h-10 w-px bg-white/20" aria-hidden="true"></span>
                <img src="{{ asset('images/logosv.png') }}"
                     alt="Logo Sekolah Vokasi IPB University"
                     width="44"
                     height="64"
                     loading="lazy"
                     class="h-14 sm:h-16 w-auto object-contain logo-sv-rim">
                <span class="h-10 w-px bg-white/20" aria-hidden="true"></span>
                <img src="{{ asset('images/logotpl.png') }}"
                     alt="Logo Program Studi TRPL Sekolah Vokasi IPB"
                     width="64"
                     height="64"
                     loading="lazy"
                     class="h-14 sm:h-16 w-auto object-contain logo-circle-rim">
            </div>

            <div class="max-w-sm md:text-right">
                <p class="font-display font-extrabold text-lg text-white leading-tight">
                    Teknologi Rekayasa Perangkat Lunak
                </p>
                <p class="text-sm text-white/70 mt-1">
                    Sekolah Vokasi IPB University
                </p>
            </div>
        </div>

        {{-- Kolom Navigasi --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 py-12">
            <div class="lg:col-span-4 space-y-4">
                <p class="text-sm text-white/75 leading-relaxed max-w-sm">
                    Portal resmi informasi akademik, katalog karya mahasiswa tervalidasi, direktori dosen, dan berita kegiatan Program Studi Sarjana Terapan (D4) TRPL.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="https://www.instagram.com/tpl.svipb" target="_blank" rel="noopener noreferrer"
                       class="min-h-[40px] px-4 inline-flex items-center gap-2 rounded-full border border-white/25 text-xs font-semibold text-white hover:border-white transition-colors">
                        <x-icon name="instagram" class="w-4 h-4" />
                        <span>@tpl.svipb</span>
                    </a>
                    <a href="https://www.tiktok.com/@tpl.svipb" target="_blank" rel="noopener noreferrer"
                       class="min-h-[40px] px-4 inline-flex items-center gap-2 rounded-full border border-white/25 text-xs font-semibold text-white hover:border-white transition-colors">
                        <x-icon name="tiktok" class="w-4 h-4" />
                        <span>TikTok</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-sm font-bold text-white mb-4">Akademik</h2>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('tentang') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Profil Prodi</a></li>
                    <li><a href="{{ route('matakuliah.user') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Kurikulum</a></li>
                    <li><a href="{{ route('homepage.dosen') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Dosen</a></li>
                    <li><a href="{{ route('dokumen') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Dokumen</a></li>
                    <li><a href="{{ route('pendaftaran') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Pendaftaran</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-sm font-bold text-white mb-4">Portal</h2>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('karya.public') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Karya Mahasiswa</a></li>
                    <li><a href="{{ route('berita.user') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Berita</a></li>
                    <li><a href="{{ route('agenda') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Agenda</a></li>
                    <li><a href="{{ route('faq') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">FAQ</a></li>
                    <li><a href="{{ route('kontak') }}" class="inline-flex items-center min-h-[36px] text-white/75 hover:text-white hover:underline underline-offset-4">Kontak</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4 space-y-4 text-sm">
                <h2 class="text-sm font-bold text-white mb-3">Alamat Kampus &amp; Kontak</h2>
                <p class="text-white/80 leading-relaxed">
                    <strong class="text-white">Kampus Bogor:</strong> Jl. Raya Pajajaran, Kota Bogor, Jawa Barat 16128
                </p>
                <p class="text-white/80 leading-relaxed">
                    <strong class="text-white">Kampus Sukabumi:</strong> Jl. Sarasa No. 45, Babakan, Kec. Cibeureum, Kota Sukabumi, Jawa Barat 43142
                </p>
                <div class="pt-2 space-y-1.5">
                    <a href="tel:02518348007" class="flex items-center gap-2.5 min-h-[36px] text-white/85 hover:text-white">
                        <x-icon name="phone" class="w-4 h-4 text-sv-dark shrink-0" />
                        <span>(0251) 8348007</span>
                    </a>
                    <a href="mailto:sv@apps.ipb.ac.id" class="flex items-center gap-2.5 min-h-[36px] text-white/85 hover:text-white">
                        <x-icon name="mail" class="w-4 h-4 text-sv-dark shrink-0" />
                        <span>sv@apps.ipb.ac.id</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-white/15 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-white/70">
            <p>&copy; {{ date('Y') }} Program Studi Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University.</p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('privasi') }}" class="hover:text-white hover:underline underline-offset-4">Kebijakan Privasi</a>
                <a href="{{ route('ketentuan') }}" class="hover:text-white hover:underline underline-offset-4">Syarat &amp; Ketentuan</a>
                <span class="font-mono text-white/60">Bogor &amp; Sukabumi</span>
            </div>
        </div>
    </div>
</footer>
