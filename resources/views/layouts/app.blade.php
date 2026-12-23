<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoTitle = html_entity_decode(trim($__env->yieldContent('title', 'Portal TRPL - Sekolah Vokasi IPB University')), ENT_QUOTES, 'UTF-8');
        $seoDesc = html_entity_decode(trim($__env->yieldContent('description', 'Portal resmi Program Studi Sarjana Terapan (D4) Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University: kurikulum, dosen, karya mahasiswa, dan berita.')), ENT_QUOTES, 'UTF-8');
        $seoCanonical = trim($__env->yieldContent('canonical', url()->current()));
        $seoImage = trim($__env->yieldContent('og_image', asset('images/og-trpl.jpg')));
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => 'Program Studi Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi IPB University',
            'alternateName' => 'TRPL SV IPB',
            'url' => url('/'),
            'logo' => asset('images/logotpl.png'),
            'email' => 'sv@apps.ipb.ac.id',
            'telephone' => '+62-251-8348007',
            'address' => [
                [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jl. Raya Pajajaran',
                    'addressLocality' => 'Bogor',
                    'addressRegion' => 'Jawa Barat',
                    'postalCode' => '16128',
                    'addressCountry' => 'ID',
                ],
                [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jl. Sarasa No. 45, Babakan, Kec. Cibeureum',
                    'addressLocality' => 'Sukabumi',
                    'addressRegion' => 'Jawa Barat',
                    'postalCode' => '43142',
                    'addressCountry' => 'ID',
                ],
            ],
            'sameAs' => [
                'https://www.instagram.com/tpl.svipb',
                'https://www.tiktok.com/@tpl.svipb',
            ],
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta property="og:site_name" content="Portal TRPL SV IPB">
    <meta property="og:locale" content="id_ID">
    @hasSection('meta')
        @yield('meta')
    @else
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDesc }}">
        <meta property="og:url" content="{{ $seoCanonical }}">
        <meta property="og:image" content="{{ $seoImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <script type="application/ld+json">@json($orgSchema)</script>

    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa-icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#101820">

    {{-- Inisialisasi tema sebelum paint untuk mencegah kedipan --}}
    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                } else if (saved === 'light') {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-paper text-ink dark:bg-night-canvas dark:text-night-ink antialiased flex flex-col min-h-screen">
    <a href="#konten-utama" class="skip-link">Loncat ke konten utama</a>

    @include('partials.navbar')

    {{-- Flash / Notifikasi Global --}}
    @if(session('success') || session('error'))
        <div x-data="{ show: true }"
             x-show="show"
             role="status"
             class="max-w-7xl w-full mx-auto px-5 sm:px-6 lg:px-8 pt-4">
            <div class="flex items-start justify-between gap-4 border px-4 py-3 text-sm {{ session('error') ? 'border-[#B42318] bg-[#FEF3F2] text-[#7A271A] dark:bg-[#3A1614] dark:text-[#FCA5A5]' : 'border-ipb bg-ipb-soft text-ink dark:bg-[#172546] dark:text-night-ink' }}">
                <div class="flex items-start gap-2.5">
                    <x-icon :name="session('error') ? 'alert' : 'check'" class="w-4 h-4 mt-0.5 shrink-0" />
                    <span>{{ session('error') ?? session('success') }}</span>
                </div>
                <button type="button" @click="show = false" aria-label="Tutup pemberitahuan" class="min-w-[32px] min-h-[32px] -my-1 flex items-center justify-center hover:opacity-70">
                    <x-icon name="close" class="w-4 h-4" />
                </button>
            </div>
        </div>
    @endif

    @yield('hero')

    <main id="konten-utama" class="flex-grow">
        @yield('content')
        @isset($slot)
            {{ $slot }}
        @endisset
    </main>

    @include('partials.footer')

    {{-- Real-time Toast Container (dibangun aman via textContent) --}}
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 w-80 max-w-[calc(100vw-2.5rem)] pointer-events-none"></div>

    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            function syncThemeLabels() {
                var isDark = document.documentElement.classList.contains('dark');
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                    btn.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
                    var moon = btn.querySelector('[data-icon-moon]');
                    var sun = btn.querySelector('[data-icon-sun]');
                    if (moon && sun) {
                        moon.classList.toggle('hidden', isDark);
                        sun.classList.toggle('hidden', !isDark);
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                syncThemeLabels();
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var nowDark = !document.documentElement.classList.contains('dark');
                        document.documentElement.classList.toggle('dark', nowDark);
                        try {
                            localStorage.setItem('theme', nowDark ? 'dark' : 'light');
                        } catch (e) {}
                        syncThemeLabels();
                    });
                });
            });

            window.showNotificationToast = function (message, link) {
                var container = document.getElementById('toast-container');
                if (!container) return;
                var toast = document.createElement('a');
                var safeHref = '#';
                if (typeof link === 'string' && (link.startsWith('/') || link.startsWith('https://') || link.startsWith('http://'))) {
                    safeHref = link;
                }
                toast.href = safeHref;
                toast.className = 'pointer-events-auto flex items-start justify-between gap-3 p-4 bg-white dark:bg-night-surface border border-ink dark:border-night-rule text-ink dark:text-night-ink text-sm';

                var body = document.createElement('div');
                body.className = 'min-w-0';
                var title = document.createElement('p');
                title.className = 'font-semibold text-xs';
                title.textContent = 'Notifikasi Baru';
                var text = document.createElement('p');
                text.className = 'text-xs text-ink-muted dark:text-night-muted mt-1 leading-snug';
                text.textContent = String(message || '');
                body.appendChild(title);
                body.appendChild(text);

                var closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
                closeBtn.className = 'text-ink-muted hover:text-ink dark:text-night-muted shrink-0 px-1';
                closeBtn.textContent = '×';
                closeBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    toast.remove();
                });

                toast.appendChild(body);
                toast.appendChild(closeBtn);
                container.appendChild(toast);
                setTimeout(function () { toast.remove(); }, 6000);
            };
        })();
    </script>

    @if(config('app.env') === 'production')
    <script nonce="{{ $cspNonce ?? '' }}">
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }
    </script>
    @endif

    @stack('scripts')
</body>
</html>
