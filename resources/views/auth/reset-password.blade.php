<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kata Sandi Baru - Portal TRPL SV IPB</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink min-h-screen flex flex-col">
    <header class="border-b border-rule px-5 sm:px-8 h-[72px] flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logotpl.png') }}" alt="Logo TRPL" class="w-8 h-8 object-contain">
            <span class="font-bold text-sm text-ink">TRPL SV IPB</span>
        </a>
    </header>

    <main class="flex-1 flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-md bg-white border border-rule p-6 sm:p-8" x-data="{ s1: false, s2: false }">
            <h1 class="font-serif font-bold text-2xl text-ink">Buat Kata Sandi Baru</h1>
            <p class="text-sm text-ink-muted mt-1.5 mb-6">Minimal 12 karakter. Token API lama akan dicabut setelah pembaruan.</p>

            @if($errors->any())
                <div role="alert" class="mb-5 border border-[#B42318] bg-[#FEF3F2] px-4 py-3 text-sm text-[#7A271A]">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reset-password.submit', $token) }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="email" value="{{ $email ?? request()->query('email', '') }}">

                <div>
                    <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="password" :type="s1 ? 'text' : 'password'" name="password" required class="w-full min-h-[44px] pl-3.5 pr-12 bg-paper border border-rule rounded-sm text-sm text-ink focus:border-ipb focus:ring-ipb">
                        <button type="button" @click="s1 = !s1" :aria-label="s1 ? 'Sembunyikan sandi' : 'Lihat sandi'" class="absolute right-0 top-0 bottom-0 w-11 inline-flex items-center justify-center text-ink-muted">
                            <x-icon name="eye" x-show="!s1" class="w-4 h-4" />
                            <x-icon name="eye-off" x-show="s1" x-cloak class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Ulangi Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="password_confirmation" :type="s2 ? 'text' : 'password'" name="password_confirmation" required class="w-full min-h-[44px] pl-3.5 pr-12 bg-paper border border-rule rounded-sm text-sm text-ink focus:border-ipb focus:ring-ipb">
                        <button type="button" @click="s2 = !s2" :aria-label="s2 ? 'Sembunyikan konfirmasi sandi' : 'Lihat konfirmasi sandi'" class="absolute right-0 top-0 bottom-0 w-11 inline-flex items-center justify-center text-ink-muted">
                            <x-icon name="eye" x-show="!s2" class="w-4 h-4" />
                            <x-icon name="eye-off" x-show="s2" x-cloak class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full min-h-[44px] bg-ipb text-white font-semibold text-sm rounded-sm hover:bg-ipb-hover">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </main>
</body>
</html>
