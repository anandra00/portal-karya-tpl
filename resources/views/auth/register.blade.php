<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Portal TRPL SV IPB</title>
    <meta name="description" content="Daftar akun Portal TRPL Sekolah Vokasi IPB untuk mahasiswa @apps.ipb.ac.id dan pengguna umum.">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            try {
                if (localStorage.getItem('theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-soft dark:bg-night-canvas text-ink dark:text-night-ink min-h-screen flex flex-col">
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-screen">
        <aside class="lg:col-span-5 bg-go-dark text-white p-8 sm:p-12 flex flex-col justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo_IPB3.png') }}" width="40" height="40" alt="Logo IPB University" class="h-10 w-auto object-contain logo-circle-rim">
                <span class="h-7 w-px bg-white/25" aria-hidden="true"></span>
                <img src="{{ asset('images/logosv.png') }}" width="28" height="40" alt="Logo Sekolah Vokasi IPB" class="h-10 w-auto object-contain logo-sv-rim">
                <span class="h-7 w-px bg-white/25" aria-hidden="true"></span>
                <img src="{{ asset('images/logotpl.png') }}" width="40" height="40" alt="Logo TRPL" class="h-10 w-auto object-contain logo-circle-rim">
            </div>

            <div class="my-10 lg:my-0">
                <p class="font-mono text-xs text-[#F472B6] mb-3">TRPL SV IPB</p>
                <h1 class="font-display font-extrabold text-3xl sm:text-4xl leading-[1.1] tracking-[-0.03em]">
                    Buat Akun Portal TRPL
                </h1>
                <p class="mt-4 text-sm sm:text-base text-white/75 leading-relaxed max-w-md">
                    Mahasiswa IPB dapat menggunakan alamat @apps.ipb.ac.id untuk mengajukan karya. Pengguna umum tetap dapat mendaftar untuk memberikan ulasan pada karya terpublikasi.
                </p>
            </div>

            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-white/80 hover:text-white min-h-[44px]">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    <span>Kembali ke Beranda</span>
                </a>
                <button type="button" data-theme-toggle aria-label="Ganti tema terang/gelap" class="w-10 h-10 inline-flex items-center justify-center rounded-full border border-white/20 text-white/85 hover:text-white hover:border-white/50">
                    <x-icon name="moon" data-icon-moon class="w-4 h-4" />
                    <x-icon name="sun" data-icon-sun class="w-4 h-4 hidden" />
                </button>
            </div>
        </aside>

        <main class="lg:col-span-7 flex items-center justify-center px-5 sm:px-10 py-10">
            <div class="w-full max-w-md bg-white dark:bg-night-surface border border-rule dark:border-night-rule p-6 sm:p-8" x-data="{ showPw: false, showPw2: false }">
                <h2 class="font-display font-bold text-2xl text-ink dark:text-night-ink">Daftar Akun</h2>
                <p class="text-sm text-ink-muted dark:text-night-muted mt-1 mb-6">Kata sandi minimal 12 karakter.</p>

                @if($errors->any())
                    <div role="alert" class="mb-5 border border-[#B42318] bg-[#FEF3F2] dark:bg-[#3A1614] px-4 py-3 text-sm text-[#7A271A] dark:text-[#FCA5A5]">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="nama@apps.ipb.ac.id"
                               class="w-full min-h-[44px] px-3.5 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" :type="showPw ? 'text' : 'password'" name="password" required autocomplete="new-password"
                                   class="w-full min-h-[44px] pl-3.5 pr-12 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                            <button type="button" @click="showPw = !showPw" :aria-label="showPw ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'" class="absolute right-0 top-0 bottom-0 w-11 inline-flex items-center justify-center text-ink-muted dark:text-night-muted hover:text-ink dark:hover:text-night-ink">
                                <x-icon name="eye" x-show="!showPw" class="w-4 h-4" />
                                <x-icon name="eye-off" x-show="showPw" x-cloak class="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-ink dark:text-night-ink mb-1.5">Ulangi Kata Sandi</label>
                        <div class="relative">
                            <input id="password_confirmation" :type="showPw2 ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                                   class="w-full min-h-[44px] pl-3.5 pr-12 bg-paper dark:bg-night-canvas border border-rule dark:border-night-rule rounded-sm text-sm text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb">
                            <button type="button" @click="showPw2 = !showPw2" :aria-label="showPw2 ? 'Sembunyikan konfirmasi kata sandi' : 'Lihat konfirmasi kata sandi'" class="absolute right-0 top-0 bottom-0 w-11 inline-flex items-center justify-center text-ink-muted dark:text-night-muted hover:text-ink dark:hover:text-night-ink">
                                <x-icon name="eye" x-show="!showPw2" class="w-4 h-4" />
                                <x-icon name="eye-off" x-show="showPw2" x-cloak class="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    <p class="text-xs text-ink-muted dark:text-night-muted leading-relaxed">
                        Dengan mendaftar, Anda menyetujui <a href="{{ route('ketentuan') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Syarat &amp; Ketentuan</a> serta <a href="{{ route('privasi') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Kebijakan Privasi</a> sesuai UU PDP No. 27/2022.
                    </p>

                    <button type="submit" class="w-full min-h-[44px] bg-ipb text-white font-semibold text-sm rounded-sm hover:bg-ipb-hover mt-1">
                        Buat Akun
                    </button>
                </form>

                <p class="mt-6 pt-5 border-t border-rule dark:border-night-rule text-sm text-ink-muted dark:text-night-muted text-center">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-ink dark:text-night-ink hover:text-ipb dark:hover:text-[#8FB0FF] underline underline-offset-4 ml-1">Masuk</a>
                </p>
            </div>
        </main>
    </div>

    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            function sync() {
                var dark = document.documentElement.classList.contains('dark');
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    var m = btn.querySelector('[data-icon-moon]'), s = btn.querySelector('[data-icon-sun]');
                    if (m && s) { m.classList.toggle('hidden', dark); s.classList.toggle('hidden', !dark); }
                    btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
                });
            }
            document.addEventListener('DOMContentLoaded', function () {
                sync();
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var now = !document.documentElement.classList.contains('dark');
                        document.documentElement.classList.toggle('dark', now);
                        try { localStorage.setItem('theme', now ? 'dark' : 'light'); } catch (e) {}
                        sync();
                    });
                });
            });
        })();
    </script>
</body>
</html>
