<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Berita — DPMPTSP Kabupaten Kediri</title>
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

  * { margin:0; padding:0; box-sizing:border-box; }
  html { scroll-behavior: smooth; }
  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--cream);
    color: var(--text);
    overflow-x: hidden;
  }

  /* ===== TOP BAR ===== */
  .topbar {
    background: var(--red-deeper);
    color: rgba(255,255,255,0.75);
    font-size: 11.5px; font-weight: 500;
    letter-spacing: 0.03em;
    padding: 6px 0;
    border-bottom: 1px solid rgba(0,180,60,0.3);
  }
  .topbar-inner {
    max-width: 1280px; margin: 0 auto; padding: 0 2rem;
    display: flex; justify-content: space-between; align-items: center;
  }
  .topbar-left { display:flex; gap:20px; align-items:center; }
  .topbar-left span { display:flex; align-items:center; gap:5px; }
  .topbar-left span::before { content:''; width:5px; height:5px; border-radius:50%; background:var(--gold); display:inline-block; }
  .topbar-right { display:flex; gap:12px; align-items:center; }
  .topbar-right a {
    color: rgba(255,255,255,0.7); text-decoration:none;
    width:26px; height:26px; display:flex; align-items:center; justify-content:center;
    border:1px solid rgba(255,255,255,0.15); border-radius:4px; font-size:12px; transition: all 0.2s;
  }
  .topbar-right a:hover { background:var(--gold); color:var(--dark); border-color:var(--gold); }

  /* ===== HEADER ===== */
  header {
    background: var(--white);
    border-bottom: 3px solid var(--red);
    position: sticky; top: 0; z-index: 1000;
    box-shadow: 0 4px 30px rgba(20,20,160,0.08);
  }
  .header-inner {
    max-width: 1280px; margin: 0 auto; padding: 0 2rem;
    display: flex; align-items: center; justify-content: space-between; height: 80px;
  }
  .logo-area { display:flex; align-items:center; gap:16px; text-decoration:none; }
  nav { display:flex; align-items:center; gap:2px; }
  .nav-item {
    position: relative; font-size: 13.5px; font-weight: 600;
    color: var(--text); text-decoration: none;
    padding: 8px 16px; border-radius: 8px; cursor: pointer;
    letter-spacing: 0.01em; transition: all 0.2s;
    display: flex; align-items:center; gap:5px;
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
    position: absolute; top: calc(100% + 8px); left: 0;
    background: var(--white); border-radius: 12px; padding: 8px; min-width: 240px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.12), 0 0 0 1px var(--border);
    opacity: 0; pointer-events:none; transform: translateY(-8px); transition: all 0.2s; z-index: 999;
  }
  .nav-item:hover .dropdown,
  .nav-item:focus-within .dropdown { opacity:1; pointer-events:all; transform:translateY(0); }
  .dropdown a {
    display:block; padding:8px 12px; font-size:13px; font-weight:500;
    color: var(--text); text-decoration:none; border-radius:8px; transition: all 0.15s;
  }
  .dropdown a:hover { background:rgba(20,20,160,0.06); color:var(--red); padding-left:16px; }
  .dropdown a.active-link { background:rgba(20,20,160,0.06); color:var(--red); font-weight:700; padding-left:16px; }

  /* ===== PAGE HERO ===== */
  .page-hero {
    background: linear-gradient(105deg, var(--red-deeper) 0%, var(--red-dark) 60%, #0097E1 100%);
    padding: 48px 0 52px;
    position: relative; overflow: hidden;
  }
  .page-hero::before {
    content:''; position:absolute; top:-80px; right:-80px;
    width:400px; height:400px; border-radius:50%;
    background:rgba(0,180,60,0.07); pointer-events:none;
  }
  .page-hero::after {
    content:''; position:absolute; bottom:-60px; left:10%;
    width:240px; height:240px; border-radius:50%;
    background:rgba(255,255,255,0.03); pointer-events:none;
  }
  .page-hero-inner { max-width:1280px; margin:0 auto; padding:0 2rem; position:relative; z-index:1; }
  .breadcrumb {
    display:flex; align-items:center; gap:8px;
    font-size:12px; font-weight:500; color:rgba(255,255,255,0.55); margin-bottom:16px;
  }
  .breadcrumb a { color:rgba(255,255,255,0.55); text-decoration:none; transition:color 0.2s; }
  .breadcrumb a:hover { color:var(--gold-light); }
  .breadcrumb-sep { color:rgba(255,255,255,0.3); font-size:10px; }
  .breadcrumb-current { color:var(--gold-light); }
  .page-hero-tag {
    display:inline-flex; align-items:center; gap:8px;
    background:rgba(0,180,60,0.2); border:1px solid rgba(0,180,60,0.4);
    color:var(--gold-light); font-size:11px; font-weight:700;
    letter-spacing:0.15em; text-transform:uppercase;
    padding:5px 14px; border-radius:100px; margin-bottom:14px;
  }
  .page-hero-tag::before { content:''; width:6px; height:6px; background:var(--gold); border-radius:50%; }
  .page-hero-title {
    font-family:'Playfair Display',serif; font-size:36px; font-weight:900;
    color:var(--white); line-height:1.2; max-width:800px;
    text-shadow:0 2px 20px rgba(0,0,0,0.2); margin-bottom:20px;
  }
  .page-hero-meta { display:flex; align-items:center; gap:20px; flex-wrap:wrap; }
  .meta-item { display:flex; align-items:center; gap:7px; font-size:12.5px; color:rgba(255,255,255,0.65); font-weight:500; }
  .meta-item svg { width:14px; height:14px; fill:none; stroke:var(--gold); stroke-width:2; flex-shrink:0; }
  .meta-divider { width:1px; height:14px; background:rgba(255,255,255,0.2); }

  /* ===== MAIN LAYOUT ===== */
  .main-layout {
    max-width:1280px; margin:0 auto; padding:56px 2rem 80px;
    display:grid; grid-template-columns:1fr 340px; gap:48px; align-items:start;
  }

  /* ===== ARTIKEL ===== */
  .artikel-featured-wrap {
    width:100%; height:460px; border-radius:20px; overflow:hidden;
    margin-bottom:36px; position:relative;
    box-shadow:0 8px 40px rgba(20,20,160,0.1);
    background:linear-gradient(135deg,#f0d6da,#fce4e4);
  }
  .artikel-featured-wrap img {
    width:100%; height:100%; object-fit:cover; display:block;
  }
  .ig-badge {
    position:absolute; top:16px; left:16px;
    background:rgba(255,255,255,0.95); border-radius:8px; padding:5px 12px;
    font-size:11px; font-weight:700; color:#E1306C; letter-spacing:0.04em;
    display:flex; align-items:center; gap:6px; backdrop-filter:blur(4px);
  }
  .ig-badge::before { content:''; width:8px; height:8px; background:#E1306C; border-radius:2px; display:inline-block; }

  .artikel-lead {
    font-size:17px; font-weight:500; color:var(--text);
    line-height:1.8; margin-bottom:28px; padding-bottom:28px;
    border-bottom:2px solid var(--border);
  }
  .artikel-body p { font-size:15px; line-height:1.9; color:#3D2025; margin-bottom:22px; }
  .artikel-body h3 {
    font-family:'Playfair Display',serif; font-size:22px; font-weight:700;
    color:var(--text); margin:36px 0 14px; line-height:1.3;
  }
  .artikel-body blockquote {
    border-left:4px solid var(--gold);
    background:linear-gradient(135deg,#FFF8E7,#FFF1D6);
    border-radius:0 12px 12px 0; padding:20px 24px; margin:28px 0;
    font-size:15.5px; font-style:italic; color:#1A5C3A; line-height:1.7;
  }
  .artikel-body blockquote cite {
    display:block; margin-top:10px; font-size:12.5px;
    font-style:normal; font-weight:700; color:#0A3D2A; letter-spacing:0.04em;
  }
  .artikel-img-wrap {
    width:100%; height:300px; border-radius:14px; overflow:hidden;
    margin:28px 0 8px; background:linear-gradient(135deg,#f0d6da,#fce4e4);
    box-shadow:0 4px 24px rgba(0,0,0,0.08);
  }
  .artikel-img-wrap img { width:100%; height:100%; object-fit:cover; display:block; }
  .artikel-img-caption { text-align:center; font-size:12px; color:var(--muted); font-style:italic; margin-bottom:28px; }

  .artikel-tags {
    display:flex; align-items:center; gap:8px; flex-wrap:wrap;
    margin-top:40px; padding-top:28px; border-top:1px solid var(--border);
  }
  .tags-label { font-size:12px; font-weight:700; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-right:4px; }
  .tag {
    font-size:12px; font-weight:600; color:var(--red);
    background:rgba(20,20,160,0.07); border:1px solid rgba(20,20,160,0.15);
    padding:5px 14px; border-radius:100px; text-decoration:none; transition:all 0.2s;
  }
  .tag:hover { background:var(--red); color:var(--white); }

  .artikel-share {
    display:flex; align-items:center; gap:10px; margin-top:28px;
    padding:20px 24px; background:var(--white);
    border-radius:14px; border:1px solid var(--border); flex-wrap:wrap;
  }
  .share-label { font-size:13px; font-weight:700; color:var(--text); margin-right:4px; }
  .share-btn {
    display:inline-flex; align-items:center; gap:7px;
    font-size:12.5px; font-weight:600; padding:8px 16px;
    border-radius:8px; text-decoration:none; transition:all 0.2s; cursor:pointer; border:none;
  }
  .share-btn svg { width:14px; height:14px; fill:none; stroke:currentColor; stroke-width:2; }
  .share-ig { background:#fce4f0; color:#C13584; }
  .share-ig:hover { background:#C13584; color:white; }
  .share-fb { background:#e8eef8; color:#1877F2; }
  .share-fb:hover { background:#1877F2; color:white; }
  .share-wa { background:#e6f8ef; color:#25D366; }
  .share-wa:hover { background:#25D366; color:white; }
  .share-copy { background:#f5f0f0; color:var(--muted); }
  .share-copy:hover { background:var(--muted); color:white; }

  /* ===== SIDEBAR ===== */
  .sidebar { display:flex; flex-direction:column; gap:28px; }
  .sidebar-box {
    background:var(--white); border-radius:16px; overflow:hidden;
    border:1px solid var(--border); box-shadow:0 2px 20px rgba(0,0,0,0.04);
  }
  .sidebar-box-header {
    padding:16px 20px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; gap:10px;
  }
  .sidebar-box-header-line {
    width:3px; height:18px;
    background:linear-gradient(to bottom,var(--gold),var(--red));
    border-radius:2px; flex-shrink:0;
  }
  .sidebar-box-title { font-size:13px; font-weight:700; color:var(--text); letter-spacing:0.04em; text-transform:uppercase; }
  .sidebar-box-body { padding:16px 20px; }

  .sidebar-layanan-list { display:flex; flex-direction:column; gap:10px; }
  .sidebar-layanan-btn {
    display:flex; align-items:center; justify-content:space-between;
    padding:13px 16px; border-radius:10px; text-decoration:none;
    font-size:13px; font-weight:700; transition:all 0.2s; border:none;
  }
  .sidebar-layanan-btn svg { width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:2; }
  .sidebar-layanan-btn-red { background:var(--red); color:var(--white); }
  .sidebar-layanan-btn-red:hover { background:var(--red-dark); }
  .sidebar-layanan-btn-navy { background:#1A2744; color:var(--white); }
  .sidebar-layanan-btn-navy:hover { background:#0D1A30; }
  .sidebar-layanan-btn-green { background:#1E5C1E; color:var(--white); }
  .sidebar-layanan-btn-green:hover { background:#0E3A0E; }

  .sidebar-berita-list { display:flex; flex-direction:column; }
  .sidebar-berita-item {
    display:flex; gap:14px; padding:14px 0;
    border-bottom:1px solid rgba(20,20,160,0.07);
    text-decoration:none; transition:all 0.2s;
  }
  .sidebar-berita-item:last-child { border:none; padding-bottom:0; }
  .sidebar-berita-item:hover .sidebar-berita-title { color:var(--red); }
  .sidebar-berita-thumb {
    width:72px; height:56px; border-radius:8px; flex-shrink:0;
    object-fit:cover; background:linear-gradient(135deg,#f0d6da,#fce4e4);
  }
  .sidebar-berita-info { flex:1; min-width:0; }
  .sidebar-berita-date { font-size:10.5px; color:var(--muted); font-weight:500; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:4px; }
  .sidebar-berita-title {
    font-size:13px; font-weight:700; color:var(--text); line-height:1.45; transition:color 0.2s;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
  }

  .sidebar-kontak-list { display:flex; flex-direction:column; gap:14px; }
  .sidebar-kontak-item { display:flex; gap:12px; align-items:flex-start; font-size:13px; color:var(--text); line-height:1.6; }
  .sidebar-kontak-icon {
    width:32px; height:32px; background:rgba(20,20,160,0.08);
    border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;
  }
  .sidebar-kontak-icon svg { width:15px; height:15px; fill:none; stroke:var(--red); stroke-width:2; }
  .sidebar-kontak-label { font-size:11px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.06em; display:block; margin-bottom:2px; }

  /* ===== BERITA TERKAIT ===== */
  .related-section { background:var(--white); padding:60px 0; border-top:1px solid var(--border); }
  .related-inner { max-width:1280px; margin:0 auto; padding:0 2rem; }
  .section-tag {
    display:inline-flex; align-items:center; gap:8px;
    font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase;
    color:var(--red); margin-bottom:12px;
  }
  .section-tag::before { content:''; width:24px; height:2px; background:var(--gold); }
  .section-title {
    font-family:'Playfair Display',serif; font-size:32px; font-weight:900;
    color:var(--text); line-height:1.15; margin-bottom:32px;
  }
  .related-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
  .berita-card {
    background:var(--cream); border-radius:16px; overflow:hidden;
    box-shadow:0 2px 20px rgba(0,0,0,0.05); transition:all 0.3s;
    cursor:pointer; text-decoration:none; display:block; border:1px solid var(--border);
  }
  .berita-card:hover { transform:translateY(-6px); box-shadow:0 16px 48px rgba(20,20,160,0.1); }
  .berita-img-placeholder {
    width:100%; height:200px; position:relative; overflow:hidden;
    background:linear-gradient(135deg,#f0d6da,#fce4e4);
  }
  .berita-img-placeholder img { width:100%; height:100%; object-fit:cover; display:block; }
  .ig-tag {
    position:absolute; top:12px; left:12px;
    background:rgba(255,255,255,0.95); border-radius:8px; padding:4px 10px;
    font-size:10.5px; font-weight:700; color:#E1306C; letter-spacing:0.04em;
    display:flex; align-items:center; gap:5px; backdrop-filter:blur(4px);
  }
  .ig-tag::before { content:''; width:8px; height:8px; background:#E1306C; border-radius:2px; display:inline-block; }
  .berita-body { padding:20px; }
  .berita-date { font-size:11px; color:var(--muted); font-weight:500; margin-bottom:8px; text-transform:uppercase; letter-spacing:0.06em; }
  .berita-title { font-size:15px; font-weight:700; color:var(--text); line-height:1.5; margin-bottom:10px; }
  .berita-excerpt { font-size:13px; color:var(--muted); line-height:1.65; }

  /* ===== FOOTER ===== */
  footer {
    background:var(--red-deeper); color:rgba(255,255,255,0.75);
    padding-top:60px; position:relative; overflow:hidden;
  }
  footer::before {
    content:''; position:absolute; top:-60px; right:-60px;
    width:300px; height:300px; border-radius:50%;
    background:rgba(0,180,60,0.05); pointer-events:none;
  }
  .footer-inner {
    max-width:1280px; margin:0 auto; padding:0 2rem 48px;
    display:grid; grid-template-columns:2.2fr 1fr 1fr 1fr 1fr; gap:40px;
  }
  .footer-logo { display:flex; align-items:center; gap:12px; margin-bottom:16px; }
  .footer-desc { font-size:13px; line-height:1.8; color:rgba(255,255,255,0.55); margin-bottom:20px; }
  .footer-contact-item {
    display:flex; align-items:flex-start; gap:10px;
    font-size:12.5px; color:rgba(255,255,255,0.65); margin-bottom:10px; line-height:1.6;
  }
  .footer-contact-item svg { width:14px; height:14px; fill:none; stroke:var(--gold); stroke-width:2; flex-shrink:0; margin-top:2px; }
  .footer-col-title {
    font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase;
    color:var(--gold); margin-bottom:16px; padding-bottom:10px;
    border-bottom:1px solid rgba(0,180,60,0.2);
  }
  .footer-links { list-style:none; }
  .footer-links li { margin-bottom:8px; }
  .footer-links a {
    font-size:12.5px; color:rgba(255,255,255,0.55); text-decoration:none;
    transition:all 0.2s; display:flex; align-items:center; gap:6px;
  }
  .footer-links a::before { content:'›'; color:var(--gold); font-size:14px; }
  .footer-links a:hover { color:var(--white); padding-left:4px; }
  .footer-bottom {
    border-top:1px solid rgba(255,255,255,0.08); padding:18px 2rem;
    max-width:1280px; margin:0 auto;
    display:flex; justify-content:space-between; align-items:center;
    font-size:12px; color:rgba(255,255,255,0.35);
  }
  .footer-bottom-bar { background:rgba(0,0,0,0.2); border-top:1px solid rgba(255,255,255,0.06); }

  ::-webkit-scrollbar { width:6px; }
  ::-webkit-scrollbar-track { background:#e8eef8; }
  ::-webkit-scrollbar-thumb { background:var(--red); border-radius:3px; }
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-inner">
    <div class="topbar-left">
      <span>Jam Layanan: Senin–Jumat 08.00–16.00 WIB</span>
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

<!-- HEADER -->
<header>
  <div class="header-inner">
    <a class="logo-area" href="{{ route('home') }}">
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

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span class="breadcrumb-sep">›</span>
      <a href="#">Informasi Publik</a>
      <span class="breadcrumb-sep">›</span>
      <a href="#">Berita</a>
      <span class="breadcrumb-sep">›</span>
      <span class="breadcrumb-current">Detail Berita</span>
    </div>
    <div class="page-hero-tag">Media Sosial &amp; Berita</div>
    <h1 class="page-hero-title">{{ $news->title }}</h1>
    <div class="page-hero-meta">
      <div class="meta-item">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        {{ optional($news->published_at)->translatedFormat('d F Y') ?? '-' }}
      </div>
      <div class="meta-divider"></div>
      <div class="meta-item">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Tim Redaksi DPMPTSP
      </div>
      <div class="meta-divider"></div>
      <div class="meta-item">
        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Informasi Publik
      </div>
    </div>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-layout">

  <!-- ARTIKEL -->
  <article>

    <div class="artikel-featured-wrap">
      <img src="{{ $news->publicImageUrl() }}" alt="{{ $news->title }}" onerror="this.style.display='none'">
      <div class="ig-badge">@dpmptspkabupatenkediri</div>
    </div>

    <div class="artikel-body">{!! $news->content !!}</div>

    <!-- Tags -->
    <div class="artikel-tags"><span class="tags-label">Slug:</span><a href="#" class="tag">{{ $news->slug }}</a><a href="#" class="tag">Berita</a><a href="#" class="tag">DPMPTSP</a></div>

    <!-- Share -->
    <div class="artikel-share">
      <span class="share-label">Bagikan:</span>
      <a href="#" class="share-btn share-ig">
        <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
        Instagram
      </a>
      <a href="#" class="share-btn share-fb">
        <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
        Facebook
      </a>
      <a href="#" class="share-btn share-wa">
        <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
        WhatsApp
      </a>
      <button class="share-btn share-copy">
        <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
        Salin Tautan
      </button>
    </div>

  </article>

  <!-- SIDEBAR -->
  <aside class="sidebar">

    <!-- Akses Layanan -->
    <div class="sidebar-box">
      <div class="sidebar-box-header">
        <div class="sidebar-box-header-line"></div>
        <div class="sidebar-box-title">Akses Layanan Digital</div>
      </div>
      <div class="sidebar-box-body">
        <div class="sidebar-layanan-list">
          <a href="https://oss.go.id" target="_blank" class="sidebar-layanan-btn sidebar-layanan-btn-red">
            OSS — Perizinan Pusat
            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="#" class="sidebar-layanan-btn sidebar-layanan-btn-navy">
            SIMPATIK — Perizinan Daerah
            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="#" class="sidebar-layanan-btn sidebar-layanan-btn-green">
            SIDAPOTIK — Data Investasi
            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>

    <!-- Berita Lainnya -->
    <div class="sidebar-box">
      <div class="sidebar-box-header">
        <div class="sidebar-box-header-line"></div>
        <div class="sidebar-box-title">Berita Lainnya</div>
      </div>
      <div class="sidebar-box-body">
        <div class="sidebar-berita-list">
          @forelse ($relatedNews as $item)
          <a href="{{ route('news.show', $item->slug) }}" class="sidebar-berita-item">
            <img src="{{ $item->publicImageUrl() }}" alt="{{ $item->title }}" class="sidebar-berita-thumb" onerror="this.style.background='linear-gradient(135deg,#f0d6da,#fce4e4)'">
            <div class="sidebar-berita-info">
              <div class="sidebar-berita-date">{{ optional($item->published_at)->translatedFormat('d M Y') ?? '-' }}</div>
              <div class="sidebar-berita-title">{{ $item->title }}</div>
            </div>
          </a>
          @empty
          <div class="sidebar-berita-title">Belum ada berita lainnya.</div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Kontak -->
    <div class="sidebar-box">
      <div class="sidebar-box-header">
        <div class="sidebar-box-header-line"></div>
        <div class="sidebar-box-title">Hubungi Kami</div>
      </div>
      <div class="sidebar-box-body">
        <div class="sidebar-kontak-list">
          <div class="sidebar-kontak-item">
            <div class="sidebar-kontak-icon">
              <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <span class="sidebar-kontak-label">Alamat</span>
              Jl. Soekarno Hatta No.14, Katang, Sukorejo, Kec. Ngasem, Kabupaten Kediri 64184
            </div>
          </div>
          <div class="sidebar-kontak-item">
            <div class="sidebar-kontak-icon">
              <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.86 7.86 19.79 19.79 0 01.77 3.18 2 2 0 012.74 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.69a16 16 0 006.4 6.4l1.06-1.06a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            </div>
            <div>
              <span class="sidebar-kontak-label">Telepon</span>
              <strong>(0354) 681227</strong>
            </div>
          </div>
          <div class="sidebar-kontak-item">
            <div class="sidebar-kontak-icon">
              <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
              <span class="sidebar-kontak-label">Email</span>
              <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="2044504d50545350604b45444952494b41420e474f0e4944">[email&#160;protected]</a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </aside>
</div>

<!-- BERITA TERKAIT -->
<section class="related-section">
  <div class="related-inner">
    <div class="section-tag">Baca Juga</div>
    <h2 class="section-title">Berita Terkait</h2>
    <div class="related-grid">
      @foreach ($relatedNews as $item)
      <a href="{{ route('news.show', $item->slug) }}" class="berita-card">
        <div class="berita-img-placeholder">
          <img src="{{ $item->publicImageUrl() }}" alt="{{ $item->title }}">
          <span class="ig-tag">@dpmptspkabupatenkediri</span>
        </div>
        <div class="berita-body">
          <div class="berita-date">{{ optional($item->published_at)->translatedFormat('d F Y') ?? '-' }}</div>
          <div class="berita-title">{{ $item->title }}</div>
          <div class="berita-excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt, 140) }}</div>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="footer-logo">
        <img src="{{ asset('images/logologo.png') }}" alt="Logo DPMPTSP Kabupaten Kediri" style="height:64px;object-fit:contain;">
      </div>
      <p class="footer-desc">Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Kediri. Melayani dengan profesional, transparan, dan terpercaya.</p>
      <div class="footer-contact-item"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>Jl. Soekarno Hatta No.14, Katang, Sukorejo, Kec. Ngasem, Kabupaten Kediri, Jawa Timur 64184</div>
      <div class="footer-contact-item"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.86 7.86 19.79 19.79 0 01.77 3.18 2 2 0 012.74 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.69a16 16 0 006.4 6.4l1.06-1.06a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg><strong>(0354) 681227</strong></div>
    </div>
    <div><div class="footer-col-title">Profil</div><ul class="footer-links">@foreach ($mainMenus->where('title', 'Profil')->first()?->children ?? [] as $child)<li><a href="{{ $child->url() }}" class="{{ $child->isCurrentOrDescendantActive() ? 'active-link' : '' }}">{{ $child->title }}</a></li>@endforeach</ul></div>
    <div><div class="footer-col-title">Layanan</div><ul class="footer-links"><li><a href="https://oss.go.id" target="_blank">OSS ? Pusat</a></li><li><a href="#">KESATU ? Daerah</a></li><li><a href="#">SIDAPOTIK</a></li></ul></div>
    <div><div class="footer-col-title">Interaksi</div><ul class="footer-links"><li><a href="#">Survey Kepuasan</a></li><li><a href="#">Proses Perizinan</a></li><li><a href="#">Proses Pengaduan</a></li></ul></div>
    <div><div class="footer-col-title">Informasi Publik</div><ul class="footer-links"><li><a href="{{ route('news.index') }}">Berita</a></li><li><a href="#">Dokumen PPID</a></li><li><a href="#">Data Perizinan</a></li><li><a href="#">Data Investasi</a></li></ul></div>
  </div>
  <div class="footer-bottom-bar"><div class="footer-bottom"><div>? 2025 DPMPTSP Kabupaten Kediri. Hak Cipta Dilindungi.</div><div>Dikembangkan oleh Bidang Data & Teknologi Informasi DPMPTSP Kab. Kediri</div></div></div>
</footer>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.nav-item')) {
      document.querySelectorAll('.dropdown').forEach(d => d.style.opacity = '');
    }
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.berita-card').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = `opacity 0.5s ease ${i*0.1}s, transform 0.5s ease ${i*0.1}s`;
    observer.observe(el);
  });

  document.querySelector('.share-copy')?.addEventListener('click', () => {
    navigator.clipboard.writeText(window.location.href).then(() => {
      const btn = document.querySelector('.share-copy');
      const original = btn.innerHTML;
      btn.innerHTML = `<svg viewBox="0 0







