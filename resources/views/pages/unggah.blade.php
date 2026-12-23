@extends('layouts.app')

@section('title', 'Unggah Karya - TRPL SV IPB')

@section('hero')
<x-page-header
    title="Unggah Karya Mahasiswa"
    subtitle="Ajukan karya untuk direview oleh pengelola portal sebelum dipublikasikan."
    :backHref="route('karya.public')"
    backLabel="Kembali ke Karya Mahasiswa" />
@endsection

@section('content')
@php
    $user = Auth::user();
    $email = $user->email ?? '';
    $isStaff = $user && in_array($user->role, ['admin', 'superadmin'], true);
    $isIpbStudent = $user && str_ends_with(strtolower($email), '@apps.ipb.ac.id');
    $canUpload = $isStaff || $isIpbStudent;

    $initialStep = 1;
    if ($errors->hasAny(['preview_karya'])) {
        $initialStep = 3;
    } elseif ($errors->hasAny(['deskripsi', 'link', 'file_karya'])) {
        $initialStep = 2;
    }
@endphp

<div class="max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16">
    @if(!$canUpload)
        <x-empty-state
            title="Akses Unggah Dibatasi"
            description="Hanya mahasiswa dengan email @apps.ipb.ac.id serta admin program studi yang dapat mengajukan karya."
            icon="lock"
            :actionHref="route('karya.public')"
            actionLabel="Lihat Karya Mahasiswa" />
    @else
        <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8"
             x-data="{
                 step: {{ $initialStep }},
                 submitting: false,
                 fileName: '',
                 preview: null,
                 validateAndNext() {
                     const ids = this.step === 1 ? ['judul', 'kategori', 'tim_pembuat', 'tahun'] : ['deskripsi', 'link'];
                     for (const id of ids) {
                         const el = document.getElementById(id);
                         if (el && !el.checkValidity()) {
                             el.reportValidity();
                             return;
                         }
                     }
                     this.step++;
                 },
                 onFile(e) {
                     const f = e.target.files && e.target.files[0];
                     if (!f) { this.fileName = ''; this.preview = null; return; }
                     this.fileName = f.name;
                     const reader = new FileReader();
                     reader.onload = (ev) => { this.preview = ev.target.result; };
                     reader.readAsDataURL(f);
                 }
             }">

            {{-- Stepper Garis Register --}}
            <ol class="grid grid-cols-3 border-b border-rule dark:border-night-rule pb-5 mb-7 gap-3">
                @foreach([1 => 'Informasi', 2 => 'Detail & Tautan', 3 => 'Media'] as $num => $label)
                    <li>
                        <button type="button"
                                @click="step = {{ $num }}"
                                class="w-full text-left pb-2 border-b-[3px] transition-colors {{ $num === 1 ? '' : '' }}"
                                :class="step === {{ $num }} ? 'border-sv dark:border-sv-dark text-ink dark:text-night-ink' : (step > {{ $num }} ? 'border-ipb text-ink dark:text-night-ink' : 'border-rule dark:border-night-rule text-ink-muted dark:text-night-muted')">
                            <span class="block font-mono text-[11px] tabular">0{{ $num }}</span>
                            <span class="block text-sm font-semibold mt-0.5">{{ $label }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>

            @if($errors->any())
                <div role="alert" class="mb-6 border border-[#B42318] bg-[#FEF3F2] dark:bg-[#3A1614] p-4 text-sm text-[#7A271A] dark:text-[#FCA5A5]">
                    <p class="font-semibold mb-1.5">Periksa kembali isian berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('karya.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }"
                  class="space-y-6">
                @csrf

                {{-- STEP 1 --}}
                <div x-show="step === 1" class="space-y-5">
                    <div>
                        <label for="judul" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Judul Karya <span class="text-sv">*</span></label>
                        <input id="judul" type="text" name="judul" value="{{ old('judul') }}" required
                               placeholder="Contoh: Aplikasi Monitoring Hidroponik Berbasis Web"
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('judul') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }} focus:border-ipb focus:ring-ipb">
                        @error('judul')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="kategori" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Kategori <span class="text-sv">*</span></label>
                            <select id="kategori" name="kategori" required
                                    class="w-full min-h-[44px] px-3 bg-paper dark:bg-night-canvas border rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('kategori') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }} focus:border-ipb focus:ring-ipb">
                                <option value="">Pilih kategori</option>
                                @foreach($categories as $kat)
                                    <option value="{{ $kat->name }}" {{ old('kategori') === $kat->name ? 'selected' : '' }}>{{ $kat->name }}</option>
                                @endforeach
                            </select>
                            @error('kategori')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="tahun" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Tahun <span class="text-sv">*</span></label>
                            <select id="tahun" name="tahun" required
                                    class="w-full min-h-[44px] px-3 bg-paper dark:bg-night-canvas border rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('tahun') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }} focus:border-ipb focus:ring-ipb">
                                @for($year = (int) date('Y'); $year >= 2020; $year--)
                                    <option value="{{ $year }}" {{ (int) old('tahun', date('Y')) === $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                            @error('tahun')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="tim_pembuat" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Nama Tim / Pembuat <span class="text-sv">*</span></label>
                        <input id="tim_pembuat" type="text" name="tim_pembuat" value="{{ old('tim_pembuat') }}" required
                               placeholder="Tuliskan nama anggota tim atau pembuat"
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('tim_pembuat') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }} focus:border-ipb focus:ring-ipb">
                        @error('tim_pembuat')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Email Akun</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" readonly
                               class="w-full min-h-[44px] px-3.5 bg-[#EAE8E1] dark:bg-[#192338] border border-rule dark:border-night-rule rounded-sm text-sm text-ink-muted dark:text-night-muted cursor-not-allowed">
                        @error('email')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- STEP 2 --}}
                <div x-show="step === 2" x-cloak class="space-y-5">
                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Deskripsi Karya <span class="text-sv">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="6" required
                                  placeholder="Jelaskan masalah yang diselesaikan, fitur utama, dan teknologi yang dipakai."
                                  class="w-full px-3.5 py-2.5 bg-paper dark:bg-night-canvas border rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('deskripsi') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }} focus:border-ipb focus:ring-ipb">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="link" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">
                            Tautan Demo / Repositori @if(!$isStaff)<span class="text-sv">*</span>@endif
                        </label>
                        <input id="link" type="url" name="link" value="{{ old('link') }}" {{ $isStaff ? '' : 'required' }}
                               placeholder="https://github.com/... atau https://drive.google.com/..."
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('link') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }} focus:border-ipb focus:ring-ipb">
                        <p class="mt-1 text-xs text-ink-muted dark:text-night-muted">Gunakan alamat lengkap berawalan http:// atau https://.</p>
                        @error('link')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="file_karya" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Laporan / Poster PDF (opsional)</label>
                        <input id="file_karya" type="file" name="file_karya" accept="application/pdf"
                               class="w-full px-3 py-2 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink">
                        <p class="mt-1 text-xs text-ink-muted dark:text-night-muted">Format PDF, maksimal 10 MB.</p>
                        @error('file_karya')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- STEP 3 --}}
                <div x-show="step === 3" x-cloak class="space-y-5">
                    <div>
                        <label for="preview_karya" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">
                            Tangkapan Layar Karya @if(!$isStaff)<span class="text-sv">*</span>@endif
                        </label>
                        <input id="preview_karya"
                               type="file"
                               name="preview_karya"
                               accept="image/jpeg,image/png,image/webp"
                               {{ $isStaff ? '' : 'required' }}
                               @change="onFile($event)"
                               class="w-full px-3 py-3 bg-paper dark:bg-night-canvas border border-dashed rounded-sm text-sm text-ink dark:text-night-ink {{ $errors->has('preview_karya') ? 'border-[#B42318]' : 'border-rule dark:border-night-rule' }}">
                        <p class="mt-1 text-xs text-ink-muted dark:text-night-muted">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                        @error('preview_karya')<p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <template x-if="preview">
                        <div class="border border-rule dark:border-night-rule bg-paper dark:bg-night-canvas p-3">
                            <img :src="preview" alt="Pratinjau gambar karya" class="w-full max-h-72 object-contain">
                            <p class="mt-2 font-mono text-xs text-ink-muted dark:text-night-muted truncate" x-text="fileName"></p>
                        </div>
                    </template>
                </div>

                {{-- Navigasi Step --}}
                <div class="pt-6 border-t border-rule dark:border-night-rule flex items-center justify-between gap-4">
                    <div>
                        <button type="button" x-show="step > 1" x-cloak @click="step--" class="min-h-[44px] px-4 border border-rule dark:border-night-rule text-sm font-semibold text-ink dark:text-night-ink hover:border-ink rounded-sm">
                            Sebelumnya
                        </button>
                        <a href="{{ route('karya.public') }}" x-show="step === 1" class="min-h-[44px] px-4 inline-flex items-center border border-rule dark:border-night-rule text-sm font-medium text-ink-muted hover:text-ink dark:text-night-muted rounded-sm">
                            Batal
                        </a>
                    </div>
                    <div>
                        <button type="button" x-show="step < 3" @click="validateAndNext()" class="min-h-[44px] px-6 bg-ink text-white dark:bg-night-ink dark:text-ink text-sm font-semibold rounded-sm hover:opacity-90">
                            Lanjut
                        </button>
                        <button type="submit" x-show="step === 3" x-cloak :disabled="submitting" class="min-h-[44px] px-6 bg-ipb text-white text-sm font-semibold rounded-sm hover:bg-ipb-hover disabled:opacity-60">
                            <span x-show="!submitting">Kirim Karya untuk Validasi</span>
                            <span x-show="submitting" x-cloak>Mengunggah...</span>
                        </button>
                    </div>
                </div>
                <p class="text-xs text-ink-muted dark:text-night-muted pt-1">
                    Dengan mengirim karya, Anda menyatakan karya ini orisinal dan menyetujui <a href="{{ route('ketentuan') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Syarat &amp; Ketentuan</a> serta <a href="{{ route('privasi') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Kebijakan Privasi</a>.
                </p>
            </form>
        </div>
    @endif
</div>
@endsection
