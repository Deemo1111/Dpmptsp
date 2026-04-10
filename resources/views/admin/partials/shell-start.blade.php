<div class="admin-shell">
    <aside class="sidebar">
        <h1>CMS DPMPTSP</h1>
        <p>Kelola navigasi, halaman profil, berita, dan popup homepage website publik.</p>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">Halaman</a>
            <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">Menu</a>
            <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">Berita</a>
            <a href="{{ route('admin.popup-settings.index') }}" class="{{ request()->routeIs('admin.popup-settings.*') ? 'active' : '' }}">Popup Homepage</a>
            <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
        </nav>
    </aside>
    <main class="main">
