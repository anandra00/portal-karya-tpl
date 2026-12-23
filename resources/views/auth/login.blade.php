<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Portal TRPL SV IPB</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-soft text-ink min-h-screen flex flex-col">
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-screen">
        {{-- Panel Identitas Kiri dengan 3 Logo Resmi Transparan --}}
        <aside class="lg:col-span-5 bg-go-dark text-white p-8 sm:p-12 flex flex-col justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo_IPB3.png') }}" alt="Logo IPB University" class="h-10 w-auto object-contain brightness-125 contrast-110">
                <span class="h-7 w-px bg-white/25" aria-hidden="true"></span>
                <img src="{{ asset('images/logosv.png') }}" alt="Logo Sekolah Vokasi IPB" class="h-10 w-auto object-contain">
                <span class="h-7 w-px bg-white/25" aria-hidden="true"></span>
                <img src="{{ asset('images/logotpl.png') }}" alt="Logo TRPL" class="h-10 w-auto object-contain">
            </div>

            <div class="my-10 lg:my-0">
                <p class="font-mono text-xs text-[#F472B6] mb-3">TRPL SV IPB</p>
                <h1 class="font-display font-extrabold text-3xl sm:text-4xl leading-[1.1] tracking-[-0.03em]">
                    Portal Karya &amp; Akademik TRPL
                </h1>
                <p class="mt-4 text-sm sm:text-base text-white/75 leading-relaxed max-w-md">
                    Masuk untuk mengunggah karya mahasiswa (email @apps.ipb.ac.id), memberi ulasan pada karya terpublikasi, atau mengelola konten program studi.
                </p>
            </div>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-white/80 hover:text-white min-h-[44px] w-max">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Beranda</span>
            </a>
        </aside>

        {{-- Panel Form Kanan --}}
        <main class="lg:col-span-7 flex items-center justify-center px-5 sm:px-10 py-10">
            <div class="w-full max-w-md bg-white border border-rule p-6 sm:p-8" x-data="{ showPw: false }">
                <h2 class="font-serif font-bold text-2xl text-ink">Masuk Akun</h2>
                <p class="text-sm text-ink-muted mt-1 mb-6">Gunakan email dan kata sandi yang terdaftar.</p>

                @if(session('success'))
                    <div role="status" class="mb-5 border border-ipb bg-ipb-soft px-4 py-3 text-sm text-ink">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div role="alert" class="mb-5 border border-[#B42318] bg-[#FEF3F2] px-4 py-3 text-sm text-[#7A271A]">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div role="alert" class="mb-5 border border-[#B42318] bg-[#FEF3F2] px-4 py-3 text-sm text-[#7A271A]">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="nama@apps.ipb.ac.id"
                               class="w-full min-h-[44px] px-3.5 bg-paper border border-rule rounded-sm text-sm text-ink focus:border-ipb focus:ring-ipb">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold text-ink">Kata Sandi</label>
                            <a href="{{ route('forgot-password') }}" class="text-xs font-medium text-ipb hover:underline">Lupa kata sandi?</a>
                        </div>
                        <div class="relative">
                            <input id="password" :type="showPw ? 'text' : 'password'" name="password" required autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="w-full min-h-[44px] pl-3.5 pr-12 bg-paper border border-rule rounded-sm text-sm text-ink focus:border-ipb focus:ring-ipb">
                            <button type="button"
                                    @click="showPw = !showPw"
                                    :aria-label="showPw ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                    class="absolute right-0 top-0 bottom-0 w-11 inline-flex items-center justify-center text-ink-muted hover:text-ink">
                                <x-icon name="eye" x-show="!showPw" class="w-4 h-4" />
                                <x-icon name="eye-off" x-show="showPw" x-cloak class="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full min-h-[44px] bg-ipb text-white font-semibold text-sm rounded-sm hover:bg-ipb-hover transition-colors">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 pt-5 border-t border-rule text-sm text-ink-muted text-center">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-ink hover:text-ipb underline underline-offset-4 ml-1">Daftar Akun</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
