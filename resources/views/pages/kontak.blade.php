@extends('layouts.app')

@section('title', 'Kontak - TRPL SV IPB')
@section('description', 'Alamat Kampus Bogor dan Sukabumi, telepon, email resmi, dan formulir pesan Program Studi D4 TRPL Sekolah Vokasi IPB University.')

@section('hero')
<x-page-header
    title="Kontak"
    subtitle="Alamat kampus, kanal komunikasi resmi, dan formulir pesan untuk pengelola program studi." />
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule divide-y divide-rule dark:divide-night-rule text-sm">
                <div class="p-5">
                    <h2 class="font-mono text-xs uppercase tracking-[0.05em] text-ink-muted dark:text-night-muted mb-2">Kampus Bogor</h2>
                    <p class="text-ink dark:text-night-ink leading-relaxed">Jl. Raya Pajajaran, Kota Bogor, Jawa Barat 16128</p>
                </div>
                <div class="p-5">
                    <h2 class="font-mono text-xs uppercase tracking-[0.05em] text-ink-muted dark:text-night-muted mb-2">Kampus Sukabumi</h2>
                    <p class="text-ink dark:text-night-ink leading-relaxed">Jl. Sarasa No. 45, Babakan, Kec. Cibeureum, Kota Sukabumi, Jawa Barat 43142</p>
                </div>
                <div class="p-5 space-y-2">
                    <h2 class="font-mono text-xs uppercase tracking-[0.05em] text-ink-muted dark:text-night-muted mb-2">Telepon &amp; Email</h2>
                    <a href="tel:02518348007" class="flex items-center gap-2 text-ink dark:text-night-ink hover:text-ipb dark:hover:text-[#8FB0FF] min-h-[36px]">
                        <x-icon name="phone" class="w-4 h-4 text-sv dark:text-sv-dark" />
                        <span>(0251) 8348007</span>
                    </a>
                    <a href="mailto:sv@apps.ipb.ac.id" class="flex items-center gap-2 text-ink dark:text-night-ink hover:text-ipb dark:hover:text-[#8FB0FF] min-h-[36px]">
                        <x-icon name="mail" class="w-4 h-4 text-sv dark:text-sv-dark" />
                        <span>sv@apps.ipb.ac.id</span>
                    </a>
                </div>
                <div class="p-5">
                    <h2 class="font-mono text-xs uppercase tracking-[0.05em] text-ink-muted dark:text-night-muted mb-2">Jam Layanan</h2>
                    <p class="text-ink-muted dark:text-night-muted">[PERLU DIISI: hari dan jam operasional layanan akademik]</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8">
            <h2 class="font-serif font-bold text-2xl text-ink dark:text-night-ink">Kirim Pesan</h2>
            <p class="text-sm text-ink-muted dark:text-night-muted mt-1.5 mb-6">
                Gunakan formulir ini untuk pertanyaan akademik, portal karya, atau pengajuan kerja sama mitra.
            </p>

            @if($errors->any())
                <div role="alert" class="mb-6 border border-[#B42318] bg-[#FEF3F2] dark:bg-[#3A1614] p-4 text-sm text-[#7A271A] dark:text-[#FCA5A5]">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kontak.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="nama_pengirim" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Nama Lengkap</label>
                        <input id="nama_pengirim" type="text" name="nama_pengirim" value="{{ old('nama_pengirim') }}" required
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                    </div>
                    <div>
                        <label for="email_pengirim" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Alamat Email</label>
                        <input id="email_pengirim" type="email" name="email_pengirim" value="{{ old('email_pengirim') }}" required
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                    </div>
                </div>

                <div>
                    <label for="subjek" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Subjek</label>
                    <input id="subjek" type="text" name="subjek" value="{{ old('subjek') }}" required
                           placeholder="Contoh: Pertanyaan magang / kerja sama"
                           class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                </div>

                <div>
                    <label for="isi_pesan" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Isi Pesan</label>
                    <textarea id="isi_pesan" name="isi_pesan" rows="5" required
                              class="w-full px-3.5 py-2.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">{{ old('isi_pesan') }}</textarea>
                </div>

                <div class="space-y-3">
                    <x-button type="submit" variant="primary">Kirim Pesan</x-button>
                    <p class="text-xs text-ink-muted dark:text-night-muted">
                        Data pesan digunakan hanya untuk menindaklanjuti pertanyaan Anda sesuai <a href="{{ route('privasi') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Kebijakan Privasi</a>.
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
