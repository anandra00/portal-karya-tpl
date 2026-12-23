@php
    $adminName = Auth::user()->name ?? 'Admin';
    $adminInit = strtoupper(substr($adminName, 0, 1));
@endphp

<header class="admin-topbar">
    <div class="topbar-left">
        <button type="button" id="menu-toggle" class="menu-toggle" aria-label="Buka menu samping">
            <x-icon name="menu" style="width:20px;height:20px;" />
        </button>
    </div>

    <div class="topbar-right">
        <a href="{{ route('home') }}" class="btn btn-secondary" style="font-size: 0.85rem; padding: 0.45rem 0.85rem;">
            <x-icon name="globe" style="width:14px;height:14px;" />
            <span class="topbar-btn-text">Lihat Web</span>
        </a>

        <button type="button" id="admin-theme-toggle" class="btn btn-secondary" aria-label="Ubah tema terang atau gelap" style="padding: 0.45rem 0.65rem;">
            <x-icon name="moon" class="admin-icon-moon" style="width:15px;height:15px;" />
            <x-icon name="sun" class="admin-icon-sun" style="width:15px;height:15px;display:none;" />
        </button>

        <div class="user-profile">
            <span class="admin-avatar-init" aria-hidden="true">{{ $adminInit }}</span>
            <span class="topbar-btn-text">{{ $adminName }}</span>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn-logout">
                <x-icon name="logout" style="width:15px;height:15px;" />
                <span class="topbar-btn-text">Keluar</span>
            </button>
        </form>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('admin-theme-toggle');
        if (!btn) return;
        var moon = btn.querySelector('.admin-icon-moon');
        var sun = btn.querySelector('.admin-icon-sun');
        function syncIcon() {
            var dark = document.documentElement.classList.contains('dark');
            if (moon) moon.style.display = dark ? 'none' : 'block';
            if (sun) sun.style.display = dark ? 'block' : 'none';
            btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
        }
        syncIcon();
        btn.addEventListener('click', function () {
            var isDark = document.documentElement.classList.toggle('dark');
            syncIcon();
            try {
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            } catch (e) {}
        });
    });
</script>
