@php
    $primaryLinks = [
        ['route' => 'home', 'label' => 'Beranda', 'active' => request()->routeIs('home')],
        ['route' => 'tentang', 'label' => 'Profil', 'active' => request()->routeIs('tentang')],
        ['route' => 'matakuliah.user', 'label' => 'Kurikulum', 'active' => request()->routeIs('matakuliah.user')],
        ['route' => 'homepage.dosen', 'label' => 'Dosen', 'active' => request()->routeIs('homepage.dosen')],
        ['route' => 'karya.public', 'label' => 'Karya', 'active' => request()->routeIs('karya.public', 'karya.public.show')],
        ['route' => 'berita.user', 'label' => 'Berita', 'active' => request()->routeIs('berita.user', 'berita.show')],
    ];

    $moreLinks = [
        ['route' => 'agenda', 'label' => 'Agenda', 'active' => request()->routeIs('agenda')],
        ['route' => 'dokumen', 'label' => 'Dokumen', 'active' => request()->routeIs('dokumen')],
        ['route' => 'pendaftaran', 'label' => 'Pendaftaran', 'active' => request()->routeIs('pendaftaran')],
        ['route' => 'faq', 'label' => 'FAQ', 'active' => request()->routeIs('faq')],
        ['route' => 'kontak', 'label' => 'Kontak', 'active' => request()->routeIs('kontak')],
    ];

    $moreActive = collect($moreLinks)->contains('active', true);
@endphp

<nav x-data="{ mobileOpen: false, moreOpen: false }"
     @keydown.escape.window="mobileOpen = false; moreOpen = false"
     aria-label="Navigasi utama"
     class="sticky top-0 z-40 bg-go-dark text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[80px] gap-4">
            {{-- Identitas Program Studi (logo transparan tanpa kotak latar) --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-h-[44px] shrink-0">
                <img src="{{ asset('images/logotpl.png') }}" alt="Logo Prodi TRPL Sekolah Vokasi IPB" width="40" height="40" class="w-10 h-10 object-contain logo-circle-rim">
                <span class="leading-tight">
                    <span class="block text-sm font-extrabold text-white tracking-[-0.01em]">TRPL SV IPB</span>
                    <span class="hidden sm:block text-xs text-white/70">Sekolah Vokasi IPB</span>
                </span>
            </a>

            {{-- Navigasi Desktop --}}
            <div class="hidden lg:flex items-center gap-1">
                @foreach($primaryLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       class="relative px-3.5 min-h-[44px] inline-flex items-center text-[15px] transition-colors {{ $item['active'] ? 'font-bold text-white' : 'font-medium text-white/75 hover:text-white' }}"
                       @if($item['active']) aria-current="page" @endif>
                        {{ $item['label'] }}
                        @if($item['active'])
                            <span class="absolute left-3.5 right-3.5 bottom-2 h-[3px] rounded-full bg-sv-dark" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach

                {{-- Dropdown Informasi Lainnya --}}
                <div class="relative" @click.outside="moreOpen = false">
                    <button type="button"
                            @click="moreOpen = !moreOpen"
                            :aria-expanded="moreOpen.toString()"
                            aria-haspopup="true"
                            class="relative px-3.5 min-h-[44px] inline-flex items-center gap-1 text-[15px] transition-colors {{ $moreActive ? 'font-bold text-white' : 'font-medium text-white/75 hover:text-white' }}">
                        <span>Informasi</span>
                        <x-icon name="chevron-down" class="w-3.5 h-3.5" />
                        @if($moreActive)
                            <span class="absolute left-3.5 right-3.5 bottom-2 h-[3px] rounded-full bg-sv-dark" aria-hidden="true"></span>
                        @endif
                    </button>

                    <div x-show="moreOpen"
                         x-cloak
                         class="absolute right-0 top-full mt-2 w-52 bg-go-slate border border-white/15 rounded-2xl py-2 z-50">
                        @foreach($moreLinks as $sub)
                            <a href="{{ route($sub['route']) }}"
                               class="flex items-center justify-between px-4 min-h-[42px] text-sm {{ $sub['active'] ? 'font-bold text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                <span>{{ $sub['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Aksi Kanan Desktop --}}
            <div class="hidden lg:flex items-center gap-2 shrink-0">
                <button type="button"
                        data-theme-toggle
                        aria-label="Aktifkan mode gelap"
                        aria-pressed="false"
                        class="w-11 h-11 inline-flex items-center justify-center rounded-full border border-white/20 text-white/85 hover:text-white hover:border-white/50 transition-colors">
                    <x-icon name="moon" data-icon-moon class="w-4 h-4" />
                    <x-icon name="sun" data-icon-sun class="w-4 h-4 hidden" />
                </button>

                @auth
                    @php
                        $unreadCount = Auth::user()->unreadNotifications->count();
                        $recentNotifications = Auth::user()->notifications()->take(5)->get()->map(function ($n) {
                            return [
                                'id' => $n->id,
                                'message' => (string) ($n->data['message'] ?? ''),
                                'link' => (string) ($n->data['link'] ?? '#'),
                                'read' => (bool) $n->read_at,
                                'created_at' => $n->created_at ? $n->created_at->diffForHumans() : '',
                            ];
                        })->values();
                        $navNotifPayload = [
                            'unreadCount' => $unreadCount,
                            'notifications' => $recentNotifications,
                            'readAllUrl' => route('notifications.read-all'),
                            'csrf' => csrf_token(),
                        ];
                    @endphp
                    <script type="application/json" id="nav-notif-data">@json($navNotifPayload)</script>
                    <div x-data="{
                            open: false,
                            unreadCount: 0,
                            notifications: [],
                            readAllUrl: '',
                            csrf: '',
                            init() {
                                try {
                                    const data = JSON.parse(document.getElementById('nav-notif-data').textContent || '{}');
                                    this.unreadCount = data.unreadCount || 0;
                                    this.notifications = data.notifications || [];
                                    this.readAllUrl = data.readAllUrl || '';
                                    this.csrf = data.csrf || '';
                                } catch (e) {}
                            },
                            markAllAsRead() {
                                fetch(this.readAllUrl, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': this.csrf,
                                        'Accept': 'application/json'
                                    }
                                }).then((res) => {
                                    if (res.ok) {
                                        this.unreadCount = 0;
                                        this.notifications.forEach((n) => n.read = true);
                                    }
                                });
                            }
                         }"
                         class="relative"
                         @click.outside="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-label="Buka notifikasi"
                                class="relative w-11 h-11 inline-flex items-center justify-center rounded-full border border-white/20 text-white/85 hover:text-white hover:border-white/50">
                            <x-icon name="bell" class="w-4 h-4" />
                            <span x-show="unreadCount > 0"
                                  x-cloak
                                  x-text="unreadCount"
                                  class="absolute top-1 right-1 min-w-[18px] h-[18px] px-1 inline-flex items-center justify-center bg-sv text-white font-mono text-[10px] font-bold rounded-full"></span>
                        </button>

                        <div x-show="open"
                             x-cloak
                             class="absolute right-0 top-full mt-2 w-80 bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-2xl overflow-hidden text-ink dark:text-night-ink z-50">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-rule dark:border-night-rule">
                                <span class="text-xs font-bold">Notifikasi</span>
                                <button type="button" x-show="unreadCount > 0" @click="markAllAsRead()" class="text-xs font-semibold text-sv hover:underline">Tandai dibaca</button>
                            </div>
                            <div class="max-h-64 overflow-y-auto divide-y divide-rule dark:divide-night-rule">
                                <template x-if="notifications.length === 0">
                                    <div class="px-4 py-6 text-center text-xs text-ink-muted dark:text-night-muted">Belum ada notifikasi.</div>
                                </template>
                                <template x-for="n in notifications" :key="n.id">
                                    <a :href="n.link" class="block px-4 py-3 hover:bg-soft dark:hover:bg-night-canvas transition-colors">
                                        <p x-text="n.message" class="text-xs leading-snug" :class="n.read ? 'font-normal' : 'font-semibold'"></p>
                                        <span x-text="n.created_at" class="text-[11px] font-mono text-ink-muted dark:text-night-muted block mt-1"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>

                    @if(in_array(Auth::user()->role, ['admin', 'superadmin'], true))
                        <a href="{{ route('dashboard') }}" class="px-3 min-h-[44px] inline-flex items-center text-sm font-semibold text-white/85 hover:text-white">Panel Admin</a>
                    @endif
                    <a href="{{ route('unggah') }}" class="px-4 min-h-[44px] inline-flex items-center text-sm font-bold bg-sv text-white hover:bg-sv-hover rounded-full">Unggah Karya</a>
                    <a href="{{ route('profile.edit') }}" class="px-3 min-h-[44px] inline-flex items-center text-sm font-medium text-white/80 hover:text-white">Profil</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 min-h-[44px] inline-flex items-center text-sm font-semibold text-[#FCA5A5] hover:text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 min-h-[44px] inline-flex items-center text-sm font-semibold text-white hover:text-white/80">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 min-h-[44px] inline-flex items-center text-sm font-bold bg-sv text-white hover:bg-sv-hover rounded-full">Daftar</a>
                @endauth
            </div>

            {{-- Kontrol Mobile --}}
            <div class="flex lg:hidden items-center gap-1.5">
                <button type="button"
                        data-theme-toggle
                        aria-label="Aktifkan mode gelap"
                        aria-pressed="false"
                        class="w-11 h-11 inline-flex items-center justify-center rounded-full text-white hover:bg-white/10">
                    <x-icon name="moon" data-icon-moon class="w-5 h-5" />
                    <x-icon name="sun" data-icon-sun class="w-5 h-5 hidden" />
                </button>
                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Buka menu navigasi"
                        class="w-11 h-11 inline-flex items-center justify-center text-white border border-white/25 rounded-full">
                    <x-icon name="menu" x-show="!mobileOpen" class="w-5 h-5" />
                    <x-icon name="close" x-show="mobileOpen" x-cloak class="w-5 h-5" />
                </button>
            </div>
        </div>
    </div>

    {{-- Drawer Mobile --}}
    <div x-show="mobileOpen"
         x-cloak
         class="lg:hidden border-t border-white/10 bg-go-dark max-h-[82vh] overflow-y-auto">
        <div class="px-5 py-4 divide-y divide-white/10">
            <div class="pb-3 space-y-1">
                @foreach(array_merge($primaryLinks, $moreLinks) as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center min-h-[44px] px-4 text-base rounded-full {{ $item['active'] ? 'font-bold text-white bg-white/10 border-l-4 border-sv-dark' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="pt-4 space-y-2.5">
                @auth
                    <a href="{{ route('unggah') }}" class="w-full min-h-[44px] inline-flex items-center justify-center bg-sv text-white font-bold text-sm rounded-full">Unggah Karya</a>
                    @if(in_array(Auth::user()->role, ['admin', 'superadmin'], true))
                        <a href="{{ route('dashboard') }}" class="w-full min-h-[44px] inline-flex items-center justify-center border border-white/25 text-white font-semibold text-sm rounded-full">Panel Admin</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="w-full min-h-[44px] inline-flex items-center justify-center border border-white/25 text-white font-medium text-sm rounded-full">Profil Akun</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center text-[#FCA5A5] font-bold text-sm border border-[#7A271A] rounded-full">Keluar</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center justify-center border border-white/30 text-white font-semibold text-sm rounded-full">Masuk</a>
                        <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center justify-center bg-sv text-white font-bold text-sm rounded-full">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
