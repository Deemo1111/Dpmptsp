<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? $siteName }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --red: #1414A0;
            --red-dark: #0D0D7A;
            --red-deeper: #080850;
            --red-light: #1C1CD0;
            --gold: #00B43C;
            --gold-light: #28D45A;
            --cream: #F0F7F4;
            --white: #FFFFFF;
            --dark: #050520;
            --text: #0D1A2D;
            --muted: #4A6070;
            --border: rgba(20,20,160,0.15);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; background: var(--cream); color: var(--text); overflow-x: hidden; }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        .container { width: min(1280px, calc(100% - 64px)); margin: 0 auto; }

        .topbar {
            background: var(--red-deeper);
            color: rgba(255,255,255,0.75);
            font-size: 11.5px;
            font-weight: 500;
            letter-spacing: 0.03em;
            padding: 6px 0;
            border-bottom: 1px solid rgba(0,180,60,0.3);
        }
        .topbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .topbar-left { display:flex; gap:20px; align-items:center; flex-wrap:wrap; }
        .topbar-left span { display:flex; align-items:center; gap:5px; }
        .topbar-left span::before { content:''; width:5px; height:5px; border-radius:50%; background:var(--gold); display:inline-block; }
        .topbar-right { display:flex; gap:12px; align-items:center; }
        .topbar-right a {
            color: rgba(255,255,255,0.7);
            width:26px;
            height:26px;
            display:flex;
            align-items:center;
            justify-content:center;
            border:1px solid rgba(255,255,255,0.15);
            border-radius:4px;
            font-size:12px;
            transition: all 0.2s;
        }
        .topbar-right a:hover { background:var(--gold); color:var(--dark); border-color:var(--gold); }

        header {
            background: var(--white);
            border-bottom: 3px solid var(--red);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 30px rgba(20,20,160,0.08);
        }
        .nav-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 80px;
        }
        .brand { display:flex; align-items:center; gap:16px; text-decoration:none; }
        nav { display:flex; align-items:center; gap:2px; flex-wrap:wrap; }
        .nav-item {
            position: relative;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: all 0.2s;
            display: flex;
            align-items:center;
            gap:5px;
        }
        .nav-item::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            height: 10px;
        }
        .nav-item:hover, .nav-item:focus-within, .nav-item.active { background: var(--red); color:var(--white); }
        .nav-item svg { width:10px; height:10px; transition:transform 0.2s; }
        .nav-item:hover svg, .nav-item:focus-within svg { transform:rotate(180deg); }
        .dropdown {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: var(--white);
            border-radius: 12px;
            padding: 8px;
            min-width: 240px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12), 0 0 0 1px var(--border);
            opacity: 0;
            pointer-events:none;
            transform: translateY(-8px);
            transition: all 0.2s;
            z-index: 999;
        }
        .nav-item:hover .dropdown,
        .nav-item:focus-within .dropdown { opacity:1; pointer-events:all; transform:translateY(0); }
        .dropdown a {
            display:block;
            padding:8px 12px;
            font-size:13px;
            font-weight:500;
            color: var(--text);
            text-decoration:none;
            border-radius:8px;
            transition: all 0.15s;
        }
        .dropdown a:hover { background:rgba(20,20,160,0.06); color:var(--red); padding-left:16px; }
        .dropdown a.active-link { background:rgba(20,20,160,0.06); color:var(--red); font-weight:700; padding-left:16px; }

        .section { padding: 72px 0; }
        .section-head { display: flex; justify-content: space-between; align-items: end; gap: 24px; margin-bottom: 28px; }
        .section-tag {
            display:inline-flex;
            align-items:center;
            gap:8px;
            color: var(--red);
            text-transform: uppercase;
            letter-spacing: .15em;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .section-tag::before { content:''; width:24px; height:2px; background:var(--gold); }
        .section-title { margin: 0 0 10px; font-family:'Playfair Display',serif; font-size: clamp(28px, 4vw, 40px); color: var(--text); line-height:1.15; }
        .section-desc { margin: 0; color: var(--muted); line-height: 1.8; max-width: 700px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
        .news-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            text-decoration:none;
            display:block;
        }
        .news-card:hover { transform:translateY(-6px); box-shadow:0 16px 48px rgba(20,20,160,0.1); }
        .news-thumb { aspect-ratio: 16 / 10; object-fit: cover; background: linear-gradient(135deg, #dce6f9, #f4f7fc); }
        .news-body { padding: 20px; }
        .news-date { margin-bottom: 8px; color: var(--muted); font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: .06em; }
        .news-card h3 { margin: 0 0 10px; font-size: 15px; line-height: 1.5; color: var(--text); }
        .news-card p { margin: 0; color: var(--muted); line-height: 1.65; font-size:13px; }
        .empty { padding: 22px; border-radius: 18px; background: #e6f7ed; color: #0f5d25; }

        footer {
            margin-top: 70px;
            background: var(--red-deeper);
            color: rgba(255,255,255,0.75);
            padding-top:60px;
            position:relative;
            overflow:hidden;
        }
        footer::before {
            content:'';
            position:absolute;
            top:-60px;
            right:-60px;
            width:300px;
            height:300px;
            border-radius:50%;
            background:rgba(0,180,60,0.05);
            pointer-events:none;
        }
        .footer-grid {
            display:grid;
            grid-template-columns:2.2fr 1fr 1fr 1fr 1fr;
            gap:40px;
            padding:0 0 48px;
            position:relative;
            z-index:1;
        }
        .footer-title {
            font-size:11px;
            font-weight:700;
            letter-spacing:0.15em;
            text-transform:uppercase;
            color:var(--gold);
            margin-bottom:16px;
            padding-bottom:10px;
            border-bottom:1px solid rgba(0,180,60,0.2);
        }
        .footer-desc { font-size:13px; line-height:1.8; color:rgba(255,255,255,0.55); margin-bottom:20px; }
        .footer-links a { display:block; padding:6px 0; font-size:12.5px; color:rgba(255,255,255,0.55); transition:all 0.2s; }
        .footer-links a:hover, .footer-links a.active-link { color:var(--white); padding-left:4px; }
        .footer-bottom { padding: 18px 0; border-top: 1px solid rgba(255,255,255,.08); font-size: 12px; color:rgba(255,255,255,0.35); }

        @media (max-width: 980px) {
            .grid-3, .footer-grid { grid-template-columns: 1fr; }
            .container { width: min(1280px, calc(100% - 32px)); }
            nav { justify-content: flex-start; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="container">
            <div class="topbar-left">
                <span>Jam Layanan: Senin-Jumat 08.00-16.00 WIB</span>
                <span>(0354) 681227</span>
            </div>
            <div class="topbar-right">
                <a href="#" title="Instagram">IG</a>
                <a href="#" title="Facebook">FB</a>
                <a href="#" title="YouTube">YT</a>
                <a href="#" title="Twitter/X">X</a>
            </div>
        </div>
    </div>
    <header>
        <div class="container nav-wrap">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logologo.png') }}" alt="Logo DPMPTSP Kabupaten Kediri" style="height:64px;object-fit:contain;">
            </a>
            <nav>
                <a class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                @foreach ($mainMenus as $menu)
                    @if ($menu->children->isNotEmpty())
                        <div class="nav-item {{ $menu->isCurrentOrDescendantActive() ? 'active' : '' }}">{{ $menu->title }}
                            <svg viewBox="0 0 12 12"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <div class="dropdown">
                                @foreach ($menu->children as $child)
                                    <a href="{{ $child->url() }}" class="{{ $child->isCurrentOrDescendantActive() ? 'active-link' : '' }}">{{ $child->title }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a class="nav-item {{ $menu->isCurrentOrDescendantActive() ? 'active' : '' }}" href="{{ $menu->url() }}">{{ $menu->title }}</a>
                    @endif
                @endforeach
            </nav>
        </div>
    </header>

    @yield('content')

    <footer>
        <div class="container footer-grid">
            <div>
                <img src="{{ asset('images/logologo.png') }}" alt="Logo DPMPTSP Kabupaten Kediri" style="height:64px;object-fit:contain; margin-bottom:16px;">
                <p class="footer-desc">Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Kediri. Melayani dengan profesional, transparan, dan terpercaya.</p>
                <div style="font-size:12.5px; color:rgba(255,255,255,0.65); line-height:1.8;">Jl. Soekarno Hatta No.14, Katang, Sukorejo, Kec. Ngasem, Kabupaten Kediri, Jawa Timur 64184</div>
            </div>
            <div>
                <div class="footer-title">Profil</div>
                <div class="footer-links">
                    @foreach ($mainMenus->where('title', 'Profil')->first()?->children ?? [] as $child)
                        <a href="{{ $child->url() }}" class="{{ $child->isCurrentOrDescendantActive() ? 'active-link' : '' }}">{{ $child->title }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="footer-title">Layanan</div>
                <div class="footer-links">
                    <a href="https://oss.go.id" target="_blank" rel="noreferrer">OSS - Pusat</a>
                    <a href="#">KESATU - Daerah</a>
                    <a href="#">SIDAPOTIK</a>
                </div>
            </div>
            <div>
                <div class="footer-title">Interaksi</div>
                <div class="footer-links">
                    <a href="#">Survey Kepuasan</a>
                    <a href="#">Proses Perizinan</a>
                    <a href="#">Proses Pengaduan</a>
                </div>
            </div>
            <div>
                <div class="footer-title">Informasi Publik</div>
                <div class="footer-links">
                    <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'active-link' : '' }}">Berita</a>
                    <a href="#">Dokumen PPID</a>
                    <a href="#">Data Perizinan</a>
                    <a href="#">Data Investasi</a>
                </div>
            </div>
        </div>
        <div class="container footer-bottom">© {{ now()->year }} DPMPTSP Kabupaten Kediri</div>
    </footer>
</body>
</html>

