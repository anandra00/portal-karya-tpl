<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Perbarui informasi profil akun Anda.
        </p>
    </header>

    @if (Route::has('verification.send'))
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-paper dark:bg-night-canvas cursor-not-allowed text-ink-muted dark:text-night-muted" :value="old('email', $user->email)" required autocomplete="username" disabled />
            <span class="text-xs text-ink-muted dark:text-night-muted mt-1.5 flex items-center gap-1.5">
                <x-icon name="info" class="w-3.5 h-3.5 shrink-0" />
                <span>Email akademik dikunci untuk menjaga keamanan hak akses unggah karya.</span>
            </span>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail() && Route::has('verification.send'))
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        Alamat email Anda belum terverifikasi.

                        <button form="send-verification" class="underline text-sm text-ipb hover:text-ipb-hover rounded-[2px] focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-ipb">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 dark:text-green-400 font-medium"
                >Berhasil disimpan.</p>
            @endif
        </div>
    </form>
</section>
