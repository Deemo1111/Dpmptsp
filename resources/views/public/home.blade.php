<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DPMPTSP Kabupaten Kediri</title>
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
    font-size: 11.5px;
    font-weight: 500;
    letter-spacing: 0.03em;
    padding: 6px 0;
    border-bottom: 1px solid rgba(0,180,60,0.3);
  }
  .topbar-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .topbar-left { display:flex; gap:20px; align-items:center; }
  .topbar-left span { display:flex; align-items:center; gap:5px; }
  .topbar-left span::before { content:''; width:5px; height:5px; border-radius:50%; background:var(--gold); display:inline-block; }
  .topbar-right { display:flex; gap:12px; align-items:center; }
  .topbar-right a {
    color: rgba(255,255,255,0.7);
    text-decoration:none;
    width:26px; height:26px;
    display:flex; align-items:center; justify-content:center;
    border:1px solid rgba(255,255,255,0.15);
    border-radius:4px;
    font-size:12px;
    transition: all 0.2s;
  }
  .topbar-right a:hover { background:var(--gold); color:var(--dark); border-color:var(--gold); }

  /* ===== HEADER ===== */
  header {
    background: var(--white);
    border-bottom: 3px solid var(--red);
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 30px rgba(20,20,160,0.08);
  }
  .header-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 80px;
  }
  .logo-area { display:flex; align-items:center; gap:16px; text-decoration:none; }
  .logo-emblem {
    width: 64px; height: 64px;
    background: linear-gradient(135deg, var(--red) 0%, var(--red-dark) 100%);
    border-radius: 12px;
    display: flex; align-items:center; justify-content:center;
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(20,20,160,0.35);
  }
  .logo-emblem::before {
    content: '';
    position:absolute; inset:0;
    background: linear-gradient(135deg, rgba(0,180,60,0.2) 0%, transparent 60%);
  }
  .logo-emblem svg { width:36px; height:36px; fill:var(--gold-light); position:relative; z-index:1; }
  .logo-text { display:flex; flex-direction:column; }
  .logo-title {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 900;
    color: var(--red);
    line-height: 1.1;
    letter-spacing: -0.01em;
  }
  .logo-sub {
    font-size: 10.5px;
    font-weight: 600;
    color: var(--muted);
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-top: 2px;
  }

  nav { display:flex; align-items:center; gap:2px; }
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
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    background: var(--white);
    border-radius: 12px;
    padding: 8px;
    min-width: 240px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.12), 0 0 0 1px var(--border);
    opacity: 0; pointer-events:none;
    transform: translateY(-8px);
    transition: all 0.2s;
    z-index: 999;
  }
  .nav-item:hover .dropdown,
  .nav-item:focus-within .dropdown {
    opacity:1; pointer-events:all; transform:translateY(0);
  }
  .dropdown a {
    display:block; padding:8px 12px;
    font-size:13px; font-weight:500;
    color: var(--text); text-decoration:none;
    border-radius:8px;
    transition: all 0.15s;
  }
  .dropdown a:hover { background:rgba(20,20,160,0.06); color:var(--red); padding-left:16px; }

  /* ===== HERO ===== */
  .hero {
    position: relative;
    height: 560px;
    overflow: hidden;
  }
  .hero-img {
    width:100%; height:100%;
    object-fit: cover;
    object-position: center;
    filter: brightness(0.9) saturate(0.9);
  }
  .hero-overlay {
    position:absolute; inset:0;
    
  }
  .hero-content {
    position:absolute; inset:0;
    display:flex; flex-direction:column;
    justify-content:center;
    padding: 0 0 0 8%;
    max-width: 700px;
  }
  .hero-badge {
    display: inline-flex; align-items:center; gap:8px;
    background: rgba(0,180,60,0.2);
    border: 1px solid rgba(0,180,60,0.5);
    color: var(--gold-light);
    font-size: 11px; font-weight:700;
    letter-spacing: 0.15em; text-transform:uppercase;
    padding: 6px 14px;
    border-radius: 100px;
    margin-bottom: 20px;
    width: fit-content;
    backdrop-filter: blur(8px);
  }
  .hero-badge::before { content:''; width:6px; height:6px; background:var(--gold); border-radius:50%; }
  .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: 48px;
    font-weight: 900;
    color: var(--white);
    line-height: 1.1;
    margin-bottom: 16px;
    text-shadow: 0 2px 30px rgba(0,0,0,0.3);
  }
  .hero-title span { color: var(--gold-light); }
  .hero-sub {
    font-size: 15px; font-weight:400;
    color: rgba(255,255,255,0.82);
    line-height: 1.7;
    margin-bottom: 32px;
    max-width: 480px;
  }
  .hero-ctas { display:flex; gap:12px; flex-wrap:wrap; }
  .btn-primary {
    background: var(--gold);
    color: var(--dark);
    font-size: 13px; font-weight:700;
    padding: 13px 28px;
    border-radius: 10px;
    text-decoration:none;
    letter-spacing:0.04em;
    text-transform:uppercase;
    transition: all 0.25s;
    box-shadow: 0 4px 20px rgba(0,180,60,0.4);
  }
  .btn-primary:hover { background:var(--gold-light); transform:translateY(-2px); box-shadow:0 8px 30px rgba(0,180,60,0.5); }
  .btn-outline {
    background: transparent;
    color: var(--white);
    font-size: 13px; font-weight:600;
    padding: 13px 28px;
    border-radius: 10px;
    text-decoration:none;
    letter-spacing:0.04em;
    text-transform:uppercase;
    border: 2px solid rgba(255,255,255,0.4);
    transition: all 0.25s;
    backdrop-filter:blur(4px);
  }
  .btn-outline:hover { background:rgba(255,255,255,0.12); border-color:rgba(255,255,255,0.7); }

  .hero-stats {
    position:absolute; bottom:0; left:0; right:0;
    background: rgba(5,5,40,0.85);
    backdrop-filter:blur(20px);
    border-top: 1px solid rgba(0,180,60,0.2);
  }
  .hero-stats-inner {
    max-width:1280px; margin:0 auto;
    padding: 16px 2rem;
    display:grid; grid-template-columns:1fr 1fr 0.8fr;
    gap:0;
  }
  .stat-group {
    display:grid;
    grid-template-columns:repeat(2,1fr);
    align-items:stretch;
    border-right: 1px solid rgba(255,255,255,0.08);
  }
  .stat-group:last-child {
    grid-template-columns:1fr;
    border-right:none;
  }
  .stat {
    text-align:center;
    padding: 12px 0;
  }
  .stat-num {
    font-family:'Playfair Display',serif;
    font-size: 28px; font-weight:700;
    color: var(--gold-light);
    line-height:1;
    margin-bottom:4px;
  }
  .stat-label { font-size:11px; color:rgba(255,255,255,0.5); font-weight:500; letter-spacing:0.05em; text-transform:uppercase; }

  /* ===== SECTION HEADER ===== */
  .section { padding: 80px 0; }
  .section-inner { max-width:1280px; margin:0 auto; padding:0 2rem; }
  .section-tag {
    display:inline-flex; align-items:center; gap:8px;
    font-size:11px; font-weight:700;
    letter-spacing:0.15em; text-transform:uppercase;
    color: var(--red);
    margin-bottom:12px;
  }
  .section-tag::before { content:''; width:24px; height:2px; background:var(--gold); }
  .section-title {
    font-family:'Playfair Display',serif;
    font-size:38px; font-weight:900;
    color: var(--text);
    line-height:1.15;
    margin-bottom:10px;
  }
  .section-desc { font-size:15px; color:var(--muted); line-height:1.7; max-width:560px; }

  /* ===== LAYANAN ===== */
  .layanan-section { background: var(--white); }
  .layanan-grid {
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:24px; margin-top:48px;
  }
  .layanan-card {
    position:relative; overflow:hidden;
    border-radius:20px;
    padding: 40px 32px;
    cursor:pointer;
    transition: all 0.35s cubic-bezier(0.23,1,0.32,1);
    text-decoration:none; display:block;
  }
  .layanan-card::before {
    content:''; position:absolute; inset:0;
    transition: opacity 0.35s;
  }
  .layanan-card:nth-child(1) { background: linear-gradient(145deg, #1414A0 0%, #0D0D7A 100%); }
  .layanan-card:nth-child(1)::before { background: radial-gradient(ellipse at top right, rgba(255,255,255,0.15) 0%, transparent 60%); }
  .layanan-card:nth-child(2) { background: linear-gradient(145deg, #1A2744 0%, #0D1A30 100%); }
  .layanan-card:nth-child(2)::before { background: radial-gradient(ellipse at top right, rgba(100,150,255,0.15) 0%, transparent 60%); }
  .layanan-card:nth-child(3) { background: linear-gradient(145deg, #1E5C1E 0%, #0E3A0E 100%); }
  .layanan-card:nth-child(3)::before { background: radial-gradient(ellipse at top right, rgba(100,255,100,0.12) 0%, transparent 60%); }
  .layanan-card:hover { transform:translateY(-8px) scale(1.02); box-shadow:0 30px 60px rgba(0,0,0,0.2); }

  .layanan-icon-wrap {
    width:72px; height:72px;
    background: rgba(255,255,255,0.15);
    border-radius:18px;
    display:flex; align-items:center; justify-content:center;
    margin-bottom:24px;
    backdrop-filter:blur(4px);
    border: 1px solid rgba(255,255,255,0.2);
  }
  .layanan-icon-wrap svg { width:36px; height:36px; fill:none; stroke:rgba(255,255,255,0.9); stroke-width:1.5; }
  .layanan-badge {
    font-size:10px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase;
    color:rgba(255,255,255,0.55);
    margin-bottom:8px;
  }
  .layanan-name {
    font-family:'Playfair Display',serif;
    font-size:26px; font-weight:700;
    color: var(--white); line-height:1.2; margin-bottom:10px;
  }
  .layanan-desc { font-size:13.5px; color:rgba(255,255,255,0.65); line-height:1.7; margin-bottom:28px; }
  .layanan-link {
    display:inline-flex; align-items:center; gap:8px;
    font-size:12.5px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase;
    color: var(--gold-light);
  }
  .layanan-link svg { width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:2; transition:transform 0.2s; }
  .layanan-card:hover .layanan-link svg { transform:translateX(4px); }
  .layanan-deco {
    position:absolute; bottom:-20px; right:-20px;
    width:120px; height:120px;
    border-radius:50%;
    background:rgba(255,255,255,0.05);
    pointer-events:none;
  }
  .layanan-deco2 {
    position:absolute; bottom:20px; right:20px;
    width:60px; height:60px;
    border-radius:50%;
    background:rgba(255,255,255,0.06);
    pointer-events:none;
  }

  /* ===== BERITA ===== */
  .berita-section { background: var(--cream); }
  .berita-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:40px; }
  .berita-link-all {
    display:inline-flex; align-items:center; gap:6px;
    font-size:13px; font-weight:700; letter-spacing:0.05em; text-transform:uppercase;
    color:var(--red); text-decoration:none;
    padding:10px 20px; border:2px solid var(--red); border-radius:8px;
    transition:all 0.2s;
  }
  .berita-link-all:hover { background:var(--red); color:var(--white); }
  .berita-link-all svg { width:14px; height:14px; fill:none; stroke:currentColor; stroke-width:2; }

  .berita-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
  .berita-card {
    background: var(--white);
    border-radius:16px; overflow:hidden;
    box-shadow: 0 2px 20px rgba(0,0,0,0.05);
    transition: all 0.3s;
    cursor:pointer; text-decoration:none; display:block;
  }
  .berita-card:hover { transform:translateY(-6px); box-shadow:0 16px 48px rgba(20,20,160,0.1); }
  .berita-img {
    width:100%; height:200px;
    object-fit:cover;
    background: linear-gradient(135deg, #e4f0f5, #e4eef5);
    display:flex; align-items:center; justify-content:center;
    position:relative; overflow:hidden;
  }
  .berita-img-placeholder {
    width:100%; height:200px;
    background: linear-gradient(135deg, #d6e4f0 0%, #e4f0fc 100%);
    display:flex; align-items:center; justify-content:center;
    position:relative; overflow:hidden;
  }
  .berita-img-placeholder::before {
    content:''; position:absolute; inset:0;
    background: linear-gradient(45deg, rgba(20,20,160,0.08) 0%, transparent 100%);
  }
  .berita-img-placeholder svg { width:48px; height:48px; opacity:0.25; fill:var(--red); }
  .ig-tag {
    position:absolute; top:12px; left:12px;
    background:rgba(255,255,255,0.95);
    border-radius:8px; padding:4px 10px;
    font-size:10.5px; font-weight:700;
    color:#E1306C; letter-spacing:0.04em;
    display:flex; align-items:center; gap:5px;
    backdrop-filter:blur(4px);
  }
  .ig-tag::before { content:''; width:8px; height:8px; background:#E1306C; border-radius:2px; display:inline-block; }
  .berita-body { padding:20px; }
  .berita-date { font-size:11px; color:var(--muted); font-weight:500; margin-bottom:8px; text-transform:uppercase; letter-spacing:0.06em; }
  .berita-title { font-size:15px; font-weight:700; color:var(--text); line-height:1.5; margin-bottom:10px; }
  .berita-excerpt { font-size:13px; color:var(--muted); line-height:1.65; }

  /* ===== FOOTER ===== */
  footer {
    background: var(--red-deeper);
    color:rgba(255,255,255,0.75);
    padding-top: 60px;
    position:relative; overflow:hidden;
  }
  footer::before {
    content:''; position:absolute; top:-60px; right:-60px;
    width:300px; height:300px;
    border-radius:50%;
    background:rgba(0,180,60,0.05);
    pointer-events:none;
  }
  .footer-inner {
    max-width:1280px; margin:0 auto;
    padding:0 2rem 48px;
    display:grid; grid-template-columns:2.2fr 1fr 1fr 1fr 1fr;
    gap:40px;
  }
  .footer-brand {}
  .footer-logo { display:flex; align-items:center; gap:12px; margin-bottom:16px; }
  .footer-logo-box {
    width:48px; height:48px;
    background:rgba(255,255,255,0.1);
    border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    border:1px solid rgba(0,180,60,0.3);
    flex-shrink:0;
  }
  .footer-logo-box svg { width:28px; height:28px; fill:var(--gold-light); }
  .footer-logo-name {
    font-family:'Playfair Display',serif;
    font-size:16px; font-weight:700;
    color:var(--white);
    line-height:1.2;
  }
  .footer-logo-sub { font-size:10px; color:rgba(255,255,255,0.45); letter-spacing:0.1em; text-transform:uppercase; }
  .footer-desc { font-size:13px; line-height:1.8; color:rgba(255,255,255,0.55); margin-bottom:20px; }
  .footer-contact-item {
    display:flex; align-items:flex-start; gap:10px;
    font-size:12.5px; color:rgba(255,255,255,0.65);
    margin-bottom:10px; line-height:1.6;
  }
  .footer-contact-item svg { width:14px; height:14px; fill:none; stroke:var(--gold); stroke-width:2; flex-shrink:0; margin-top:2px; }

  .footer-col-title {
    font-size:11px; font-weight:700;
    letter-spacing:0.15em; text-transform:uppercase;
    color:var(--gold);
    margin-bottom:16px;
    padding-bottom:10px;
    border-bottom:1px solid rgba(0,180,60,0.2);
  }
  .footer-links { list-style:none; }
  .footer-links li { margin-bottom:8px; }
  .footer-links a {
    font-size:12.5px; color:rgba(255,255,255,0.55);
    text-decoration:none;
    transition: all 0.2s;
    display:flex; align-items:center; gap:6px;
  }
  .footer-links a::before { content:'›'; color:var(--gold); font-size:14px; }
  .footer-links a:hover { color:var(--white); padding-left:4px; }

  .footer-bottom {
    border-top:1px solid rgba(255,255,255,0.08);
    padding: 18px 2rem;
    max-width:1280px; margin:0 auto;
    display:flex; justify-content:space-between; align-items:center;
    font-size:12px; color:rgba(255,255,255,0.35);
  }
  .footer-bottom-bar {
    background: rgba(0,0,0,0.2);
    border-top: 1px solid rgba(255,255,255,0.06);
  }

  /* ===== QUICK ACCESS ===== */
  .quick-access { background: var(--red); padding:0; }
  .quick-access-inner {
    max-width:1280px; margin:0 auto; padding:0 2rem;
    display:flex; overflow-x:auto;
  }
  .quick-item {
    flex:1; min-width:140px;
    display:flex; flex-direction:column; align-items:center; gap:10px;
    padding: 22px 16px;
    text-decoration:none;
    border-right:1px solid rgba(255,255,255,0.15);
    transition:background 0.2s;
  }
  .quick-item:last-child { border:none; }
  .quick-item:hover { background:rgba(255,255,255,0.1); }
  .quick-item svg { width:28px; height:28px; fill:none; stroke:rgba(255,255,255,0.8); stroke-width:1.5; }
  .quick-item span { font-size:12px; font-weight:600; color:rgba(255,255,255,0.85); text-align:center; letter-spacing:0.02em; }

  /* ===== POPUP ===== */
  .popup-overlay {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(5,5,40,0.72);
    backdrop-filter: blur(8px);
    z-index: 3000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
  }
  .popup-overlay.is-open {
    opacity: 1;
    visibility: visible;
    animation: popupFadeIn 0.45s ease forwards;
  }
  .popup-overlay.is-closing {
    opacity: 1;
    visibility: visible;
    animation: popupFadeOut 0.35s ease forwards;
  }
  .popup-card {
    position: relative;
    width: min(720px, 100%);
    background: var(--white);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(0,0,0,0.24);
    transform: translateY(18px) scale(0.98);
    transition: transform 0.25s ease;
  }
  .popup-overlay.is-open .popup-card {
    transform: translateY(0) scale(1);
    animation: popupCardIn 0.45s cubic-bezier(.2,.8,.2,1);
  }
  .popup-overlay.is-closing .popup-card {
    animation: popupCardOut 0.3s ease forwards;
  }
  .popup-close {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 999px;
    background: rgba(5,5,40,0.72);
    color: var(--white);
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
    z-index: 1;
  }
  .popup-close:hover { background: rgba(20,20,160,0.9); }
  .popup-slides {
    position: relative;
    overflow: hidden;
  }
  .popup-slide {
    display: none;
  }
  .popup-slide.active {
    display: block;
  }
  .popup-image {
    display: block;
    width: 100%;
    max-height: 80vh;
    object-fit: cover;
    background: #eef3fb;
  }
  .popup-caption {
    padding: 18px 22px 22px;
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--text);
    line-height: 1.25;
  }
  .popup-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 999px;
    background: rgba(5,5,40,0.72);
    color: var(--white);
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
    z-index: 1;
  }
  .popup-nav:hover { background: rgba(20,20,160,0.9); }
  .popup-nav.prev { left: 16px; }
  .popup-nav.next { right: 16px; }
  .popup-indicators {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 0 22px 20px;
  }
  .popup-indicator {
    width: 11px;
    height: 11px;
    border: none;
    border-radius: 999px;
    background: rgba(20,20,160,0.18);
    cursor: pointer;
    transition: transform 0.2s ease, background 0.2s ease;
  }
  .popup-indicator.active {
    background: var(--red);
    transform: scale(1.2);
  }
  @keyframes popupFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @keyframes popupCardIn {
    0% {
      opacity: 0;
      transform: translateY(32px) scale(0.94);
    }
    60% {
      opacity: 1;
      transform: translateY(-4px) scale(1.01);
    }
    100% {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }
  @keyframes popupFadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
  }
  @keyframes popupCardOut {
    from {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    to {
      opacity: 0;
      transform: translateY(20px) scale(0.96);
    }
  }

  /* ===== INFO STRIP ===== */
  .info-strip {
    background: linear-gradient(135deg, #F0F9F4 0%, #E0F5EA 100%);
    border: 1px solid rgba(0,180,60,0.25);
    border-left: 4px solid var(--gold);
    border-radius: 12px;
    padding: 16px 24px;
    display:flex; align-items:center; gap:16px;
    margin: 48px auto 0;
    max-width:1280px;
  }
  .info-strip-icon { width:36px; height:36px; fill:none; stroke:var(--gold); stroke-width:1.5; flex-shrink:0; }
  .info-strip-text { font-size:13.5px; color:#1A5C3A; }
  .info-strip-text strong { color:#0A3D2A; }


  /* ===== PETA INVESTASI ===== */
  .peta {
    padding: 80px 0;
    position: relative;
    overflow: hidden;
    background: var(--red-deeper);
  }
  .peta-bg {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover; object-position: center;
    z-index: 0;
    filter: brightness(0.6) saturate(0.9);
  }
  .peta-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(8,8,80,.58) 0%, rgba(8,8,80,.38) 100%);
    z-index: 1;
  }
  .peta .section-inner { position: relative; z-index: 2; }
  .peta-section-tag {
    display:inline-flex; align-items:center; gap:8px;
    font-size:11px; font-weight:700;
    letter-spacing:0.15em; text-transform:uppercase;
    color: var(--gold);
    margin-bottom:12px;
  }
  .peta-section-tag::before { content:''; width:24px; height:2px; background:var(--gold); }
  .peta-title {
    font-family:'Playfair Display',serif;
    font-size:38px; font-weight:900;
    color: var(--white);
    line-height:1.15;
    margin-bottom:10px;
  }
  .peta-title span { color: var(--gold-light); }
  .peta-desc { font-size:15px; color:rgba(255,255,255,0.65); line-height:1.7; max-width:560px; margin-bottom:48px; }

  .peta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }
  .peta-map-wrap {
    position: relative; border-radius: 16px; overflow: hidden;
    min-height: 360px; background: rgba(255,255,255,0.05);
    border: 1px solid rgba(0,180,60,0.2);
  }
  .peta-map-wrap img {
    width: 100%; height: 100%; object-fit: cover;
  }
  .peta-map-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(8,8,80,.24) 0%, rgba(8,8,80,0) 45%);
  }
  .peta-legend {
    position: absolute; top: 16px; left: 16px;
    display: flex; flex-direction: column; gap: 8px;
  }
  .legend-item {
    display: flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.92); border-radius: 20px;
    padding: 5px 12px; font-size: 0.75rem; font-weight: 600; color: #0D1A2D;
  }
  .legend-dot {
    width: 10px; height: 10px; border-radius: 50%;
  }
  .peta-explore {
    position: absolute; bottom: 16px; right: 16px;
    background: var(--red); color: var(--white);
    padding: 10px 18px; border-radius: 8px;
    font-size: 0.82rem; font-weight: 700;
    cursor: pointer; transition: .2s;
    border: none;
  }
  .peta-explore:hover { background: var(--red-light); }

  .invest-cards {
    display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
  }
  .invest-card {
    position: relative; border-radius: 16px; overflow: hidden;
    min-height: 168px; background: rgba(255,255,255,0.05); cursor: pointer;
    border: 1px solid rgba(0,180,60,0.15);
  }
  .invest-card img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .4s;
  }
  .invest-card:hover img { transform: scale(1.06); }
  .invest-card-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(8,8,80,.85) 0%, transparent 65%);
  }
  .invest-card-body {
    position: absolute; bottom: 12px; left: 14px; right: 14px;
  }
  .invest-card-body h4 {
    font-size: 0.78rem; color: rgba(255,255,255,.8); margin-bottom: 2px;
  }
  .invest-card-body p {
    font-family: 'Playfair Display', serif;
    font-size: 1rem; font-weight: 700; color: var(--gold-light);
  }

  @media (max-width: 768px) {
    .popup-overlay { padding: 16px; }
    .popup-card { border-radius: 18px; }
    .popup-close {
      top: 10px;
      right: 10px;
      width: 36px;
      height: 36px;
    }
    .hero-stats-inner { grid-template-columns: 1fr; }
    .stat-group {
      grid-template-columns: 1fr 1fr;
      border-right: none;
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .stat-group:last-child { grid-template-columns: 1fr; border-bottom: none; }
    .peta-grid { grid-template-columns: 1fr; }
    .invest-cards { grid-template-columns: 1fr 1fr; }
    .peta-title { font-size: 28px; }
  }

  /* scrollbar */
  ::-webkit-scrollbar { width:6px; }
  ::-webkit-scrollbar-track { background:#e8eef8; }
  ::-webkit-scrollbar-thumb { background:var(--red); border-radius:3px; }
</style>
</head>
<body>

@if ($popupItems->isNotEmpty())
<div
  class="popup-overlay"
  id="welcome-popup"
  aria-hidden="true"
  data-popup-session-key="homepage-popup-{{ $popupFingerprint }}"
>
  <div class="popup-card" role="dialog" aria-modal="true" aria-label="Informasi Utama">
    <button class="popup-close" type="button" id="popup-close" aria-label="Tutup popup">&times;</button>
    <div class="popup-slides" data-popup-slides>
      @foreach ($popupItems as $item)
      <div class="popup-slide {{ $loop->first ? 'active' : '' }}" data-popup-slide data-popup-title="{{ $item->title }}">
        <img
          class="popup-image"
          src="{{ $item->imageUrl() }}"
          alt="{{ $item->title }}"
          onerror="this.src='{{ asset('images/hero-baru.png') }}'"
        >
        <div class="popup-caption">{{ $item->title }}</div>
      </div>
      @endforeach
      @if ($popupItems->count() > 1)
      <button class="popup-nav prev" type="button" data-popup-prev aria-label="Popup sebelumnya">&#8249;</button>
      <button class="popup-nav next" type="button" data-popup-next aria-label="Popup berikutnya">&#8250;</button>
      @endif
    </div>
    @if ($popupItems->count() > 1)
    <div class="popup-indicators">
      @foreach ($popupItems as $item)
      <button class="popup-indicator {{ $loop->first ? 'active' : '' }}" type="button" data-popup-indicator data-popup-index="{{ $loop->index }}" aria-label="Tampilkan popup {{ $loop->iteration }}"></button>
      @endforeach
    </div>
    @endif
  </div>
</div>
@endif

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-inner">
    <div class="topbar-left">
      <span>Jam Layanan: Senin–Kamis 08.00–15.00 WIB ; Jum'at 08.00–14.00 WIB</span>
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
    <a class="logo-area" href="#">
      <img src="{{ asset('images/logologo.png') }}" alt="Logo DPMPTSP Kabupaten Kediri" style="height:64px;object-fit:contain;">
    </a>

    <nav>
      <a class="nav-item active" href="{{ route('home') }}">Beranda</a>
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

<!-- HERO -->
<section class="hero">
  <!-- Simpang Lima Gumul represented via CSS art + real image fallback -->
  <img class="hero-img" 
    src="{{ asset('images/hero-baru.png') }}" 
    alt="Simpang Lima Gumul Kediri"
    onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg,#050530 0%,#0D0D7A 60%,#1414A0 100%)'">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-badge">Website Resmi DPMPTSP</div>
    <h1 class="hero-title">Selamat Datang di<br><span>DPMPTSP</span><br>Kabupaten Kediri</h1>
    <p class="hero-sub">Pusat Layanan Perizinan dan Investasi Berbasis Digital — melayani dengan profesional, transparan, dan terpercaya.</p>
    <div class="hero-ctas">
      <a href="{{ route('news.index') }}" class="btn-primary">Mulai Perizinan</a>
      <a href="#peta" class="btn-outline">Informasi Investasi</a>
    </div>
  </div>
  <div class="hero-stats">
    <div class="hero-stats-inner">
      <div class="stat-group">
        <div class="stat">
          <div class="stat-num">12.4K+</div>
          <div class="stat-label">Izin Terbit 2024</div>
        </div>
        <div class="stat">
          <div class="stat-num">1.279</div>
          <div class="stat-label">Izin Terbit April</div>
        </div>
      </div>
      <div class="stat-group">
        <div class="stat">
          <div class="stat-num">Rp 500 M</div>
          <div class="stat-label">Total Investasi Bulanan</div>
        </div>
        <div class="stat">
          <div class="stat-num">Rp 2.8T</div>
          <div class="stat-label">Total Investasi 2024</div>
        </div>
      </div>
      <div class="stat-group">
        <div class="stat">
          <div class="stat-num">98.2%</div>
          <div class="stat-label">Kepuasan Masyarakat</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- QUICK ACCESS -->
<div class="quick-access">
  <div class="quick-access-inner">
    <a class="quick-item" href="#">
      <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      <span>Cek Status Izin</span>
    </a>
    <a class="quick-item" href="#">
      <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      <span>Pengaduan</span>
    </a>
    <a class="quick-item" href="#">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      <span>Survey Kepuasan</span>
    </a>
    <a class="quick-item" href="#">
      <svg viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
      <span>SOP Perizinan</span>
    </a>
    <a class="quick-item" href="#">
      <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      <span>Data Investasi</span>
    </a>
  </div>
</div>

<!-- LAYANAN KAMI -->
<section class="section layanan-section">
  <div class="section-inner">
    <div class="section-tag">Layanan Digital</div>
    <h2 class="section-title">Layanan Kami</h2>
    <p class="section-desc">Tiga pintu layanan digital terintegrasi untuk mempermudah perizinan dan investasi di Kabupaten Kediri.</p>

    <div class="layanan-grid">

      <!-- OSS -->
      <a href="https://oss.go.id" class="layanan-card" target="_blank">
        <div class="layanan-deco"></div>
        <div class="layanan-deco2"></div>
        <div class="layanan-icon-wrap">
          <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><circle cx="12" cy="10" r="3" stroke-width="1.5"/></svg>
        </div>
        <div class="layanan-badge">Perizinan Pusat</div>
        <div class="layanan-name">OSS</div>
        <p class="layanan-desc">Online Single Submission — platform perizinan berusaha terintegrasi yang diterbitkan oleh pemerintah pusat untuk seluruh jenis usaha.</p>
        <div class="layanan-link">Akses OSS <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
      </a>

      <!-- SIMPATIK -->
      <a href="#" class="layanan-card">
        <div class="layanan-deco"></div>
        <div class="layanan-deco2"></div>
        <div class="layanan-icon-wrap">
          <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <div class="layanan-badge">Perizinan Daerah</div>
        <div class="layanan-name">KESATU</div>
        <p class="layanan-desc">Kediri Satu Pintu — sistem layanan publik digital daerah Kabupaten Kediri untuk meningkatan layanan bagi masyarakat..</p>
        <div class="layanan-link">Akses KESATU <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
      </a>

      <!-- SIDAPOTIK -->
      <a href="#" class="layanan-card">
        <div class="layanan-deco"></div>
        <div class="layanan-deco2"></div>
        <div class="layanan-icon-wrap">
          <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        </div>
        <div class="layanan-badge">Investasi</div>
        <div class="layanan-name">SIDAPOTIK</div>
        <p class="layanan-desc">Sistem Informasi Data Potensi Investasi Kabupaten — portal data peluang dan realisasi investasi di Kabupaten Kediri untuk calon investor.</p>
        <div class="layanan-link">Akses SIDAPOTIK <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
      </a>

    </div>
  </div>
</section>

<!-- PETA INVESTASI -->
<section class="peta" id="peta">
  <img
    class="peta-bg"
    src="{{ asset('images/hero-baru.png') }}"
    alt="" aria-hidden="true"
  />
  <div class="section-inner">
  <div class="section-inner peta-section-inner">
    <div class="peta-section-tag">Potensi Daerah</div>
    <h2 class="peta-title">Peta Potensi <span>Investasi</span></h2>
    <p class="peta-desc">Jelajahi sebaran kawasan industri, pariwisata, pertanian, dan infrastruktur strategis di seluruh wilayah Kabupaten Kediri.</p>
    <div class="peta-grid">
      <!-- MAP -->
      <div class="peta-map-wrap">
        <img
          id="map-img"
          src="{{ asset('images/map-img.png') }}"
          alt="Peta Investasi Daerah"
        />
        <div class="peta-map-overlay"></div>
        <div class="peta-legend">
          <div class="legend-item">
            <span class="legend-dot" style="background:#1414A0"></span> Kawasan Industri
          </div>
          <div class="legend-item">
            <span class="legend-dot" style="background:#0097E1"></span> Pariwisata
          </div>
          <div class="legend-item">
            <span class="legend-dot" style="background:#00B43C"></span> Lahan Strategis
          </div>
        </div>
        <button class="peta-explore">&#9654; Eksplorasi Peta Investasi</button>
      </div>

      <!-- INVEST CARDS -->
      <div class="invest-cards">
        <div class="invest-card">
          <img id="invest-1"
            src="{{ asset('images/pg-ngadirejo-img.jpeg') }}"
            alt="Sektor Industri" />
          <div class="invest-card-overlay"></div>
          <div class="invest-card-body">
            <h4>Investasi Industri</h4>
            <p>Rp 750 Miliar</p>
          </div>
        </div>
        <div class="invest-card">
          <img id="invest-2"
            src="{{ asset('images/air-terjun-img.jpg') }}"
            alt="Sektor Pariwisata" />
          <div class="invest-card-overlay"></div>
          <div class="invest-card-body">
            <h4>Investasi Pariwisata</h4>
            <p>Rp 750 Miliar</p>
          </div>
        </div>
        <div class="invest-card">
          <img id="invest-3"
            src="{{ asset('images/pertanian-img.jfif') }}"
            alt="Sektor Pertanian" />
          <div class="invest-card-overlay"></div>
          <div class="invest-card-body">
            <h4>Investasi Pertanian</h4>
            <p>Rp 750 Miliar</p>
          </div>
        </div>
        <div class="invest-card">
          <img id="invest-4"
            src="{{ asset('images/jalan-tol-img.jpg') }}"
            alt="Sektor Infrastruktur" />
          <div class="invest-card-overlay"></div>
          <div class="invest-card-body">
            <h4>Investasi Infrastruktur</h4>
            <p>Rp 750 Miliar</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- BERITA INSTAGRAM -->
<section class="section berita-section">
  <div class="section-inner">
    <div class="berita-header">
      <div>
        <div class="section-tag">Media Sosial</div>
        <h2 class="section-title">Berita & Informasi Terkini</h2>
        <p class="section-desc">Informasi terbaru dari Instagram resmi @dpmptspkabupatenkediri</p>
      </div>
      <a href="{{ route('news.index') }}" class="berita-link-all">
        Lihat Semua
        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="berita-grid">
      @forelse ($latestNews as $item)
      <a href="{{ route('news.show', $item->slug) }}" class="berita-card">
        <div class="berita-img-placeholder">
          <img src="{{ $item->coverImageUrl() ?: asset('images/berita-1.jpg') }}" alt="{{ $item->title }}" style="width:100%;height:200px;object-fit:cover;">
          <span class="ig-tag">@dpmptspkabupatenkediri</span>
        </div>
        <div class="berita-body">
          <div class="berita-date">{{ optional($item->published_at)->translatedFormat('d F Y') ?? '-' }}</div>
          <div class="berita-title">{{ $item->title }}</div>
          <div class="berita-excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt, 170) }}</div>
        </div>
      </a>
      @empty
      <div class="berita-card"><div class="berita-body"><div class="berita-title">Belum ada berita</div><div class="berita-excerpt">Konten berita akan muncul di sini setelah dipublikasikan dari panel admin.</div></div></div>
      @endforelse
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
      <div class="footer-contact-item">
        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Jl. Soekarno Hatta No.14, Katang, Sukorejo, Kec. Ngasem, Kabupaten Kediri, Jawa Timur 64184
      </div>
      <div class="footer-contact-item">
        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.86 7.86 19.79 19.79 0 01.77 3.18 2 2 0 012.74 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.69a16 16 0 006.4 6.4l1.06-1.06a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
        <strong>(0354) 681227</strong>
      </div>
    </div>
    <div>
      <div class="footer-col-title">Profil</div>
      <ul class="footer-links">
        @foreach ($mainMenus->where('title', 'Profil')->first()?->children ?? [] as $child)
        <li><a href="{{ $child->url() }}" class="{{ $child->isCurrentOrDescendantActive() ? 'active-link' : '' }}">{{ $child->title }}</a></li>
        @endforeach
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Layanan</div>
      <ul class="footer-links">
        <li><a href="https://oss.go.id" target="_blank">OSS ? Pusat</a></li>
        <li><a href="#">KESATU ? Daerah</a></li>
        <li><a href="#">SIDAPOTIK</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Interaksi</div>
      <ul class="footer-links">
        <li><a href="#">Survey Kepuasan</a></li>
        <li><a href="#">Proses Perizinan</a></li>
        <li><a href="#">Proses Pengaduan</a></li>
      </ul>
      <div class="footer-col-title" style="margin-top:24px">Tautan</div>
      <ul class="footer-links">
        <li><a href="#">Pemkab Kediri</a></li>
        <li><a href="#">BKPM / BPKM</a></li>
        <li><a href="https://oss.go.id" target="_blank">OSS RI</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Informasi Publik</div>
      <ul class="footer-links">
        <li><a href="{{ route('news.index') }}">Berita</a></li>
        <li><a href="#">Dokumen PPID</a></li>
        <li><a href="#">Data Perizinan</a></li>
        <li><a href="#">Data Investasi</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom-bar">
    <div class="footer-bottom">
      <div>? 2025 DPMPTSP Kabupaten Kediri. Hak Cipta Dilindungi.</div>
      <div>Dikembangkan oleh Bidang Data & Teknologi Informasi DPMPTSP Kab. Kediri</div>
    </div>
  </div>
</footer>

<script>
  const welcomePopup = document.getElementById('welcome-popup');
  const popupCloseButton = document.getElementById('popup-close');
  const popupSessionKey = welcomePopup?.dataset.popupSessionKey;
  const popupSlides = Array.from(document.querySelectorAll('[data-popup-slide]'));
  const popupIndicators = Array.from(document.querySelectorAll('[data-popup-indicator]'));
  const popupPrevButton = document.querySelector('[data-popup-prev]');
  const popupNextButton = document.querySelector('[data-popup-next]');
  let isPopupClosing = false;
  let activePopupIndex = popupSlides.findIndex((slide) => slide.classList.contains('active'));
  let popupAutoSlideTimer = null;

  if (activePopupIndex < 0) {
    activePopupIndex = 0;
  }

  function renderPopupSlide(index) {
    if (!popupSlides.length) return;

    activePopupIndex = (index + popupSlides.length) % popupSlides.length;

    popupSlides.forEach((slide, slideIndex) => {
      slide.classList.toggle('active', slideIndex === activePopupIndex);
    });

    popupIndicators.forEach((indicator, indicatorIndex) => {
      indicator.classList.toggle('active', indicatorIndex === activePopupIndex);
    });
  }

  function restartPopupAutoSlide() {
    if (popupAutoSlideTimer) {
      window.clearInterval(popupAutoSlideTimer);
    }

    if (popupSlides.length <= 1) {
      return;
    }

    popupAutoSlideTimer = window.setInterval(() => {
      renderPopupSlide(activePopupIndex + 1);
    }, 3000);
  }

  function openWelcomePopup() {
    if (!welcomePopup || welcomePopup.classList.contains('is-open')) return;
    welcomePopup.classList.add('is-open');
    welcomePopup.setAttribute('aria-hidden', 'false');
    renderPopupSlide(activePopupIndex);
    restartPopupAutoSlide();
  }

  function closeWelcomePopup() {
    if (!welcomePopup || isPopupClosing || !welcomePopup.classList.contains('is-open')) return;
    isPopupClosing = true;
    if (popupSessionKey) {
      sessionStorage.setItem(popupSessionKey, 'closed');
    }
    if (popupAutoSlideTimer) {
      window.clearInterval(popupAutoSlideTimer);
      popupAutoSlideTimer = null;
    }
    welcomePopup.classList.remove('is-open');
    welcomePopup.classList.add('is-closing');
  }

  if (welcomePopup && popupSessionKey && !sessionStorage.getItem(popupSessionKey)) {
    openWelcomePopup();
  }

  popupPrevButton?.addEventListener('click', () => {
    renderPopupSlide(activePopupIndex - 1);
    restartPopupAutoSlide();
  });

  popupNextButton?.addEventListener('click', () => {
    renderPopupSlide(activePopupIndex + 1);
    restartPopupAutoSlide();
  });

  popupIndicators.forEach((indicator) => {
    indicator.addEventListener('click', () => {
      renderPopupSlide(parseInt(indicator.dataset.popupIndex || '0', 10));
      restartPopupAutoSlide();
    });
  });

  popupCloseButton?.addEventListener('click', closeWelcomePopup);

  welcomePopup?.addEventListener('click', (e) => {
    if (e.target === welcomePopup) {
      closeWelcomePopup();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && welcomePopup?.classList.contains('is-open')) {
      closeWelcomePopup();
    }

    if (!welcomePopup?.classList.contains('is-open') || popupSlides.length <= 1) {
      return;
    }

    if (e.key === 'ArrowLeft') {
      renderPopupSlide(activePopupIndex - 1);
      restartPopupAutoSlide();
    }

    if (e.key === 'ArrowRight') {
      renderPopupSlide(activePopupIndex + 1);
      restartPopupAutoSlide();
    }
  });

  welcomePopup?.addEventListener('animationend', (e) => {
    if (e.animationName === 'popupFadeOut') {
      welcomePopup.classList.remove('is-closing');
      welcomePopup.setAttribute('aria-hidden', 'true');
      isPopupClosing = false;
    }
  });

  // Smooth nav highlight on scroll
  const sections = document.querySelectorAll('section[id]');
  const navItems = document.querySelectorAll('.nav-item');

  // Close dropdown on outside click
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.nav-item')) {
      document.querySelectorAll('.dropdown').forEach(d => d.style.opacity = '');
    }
  });

  // Animate stats counting
  function animateCount(el, target, suffix='') {
    let start = 0;
    const dur = 2000;
    const step = target / (dur / 16);
    const timer = setInterval(() => {
      start += step;
      if (start >= target) { start = target; clearInterval(timer); }
      el.textContent = Math.round(start).toLocaleString('id-ID') + suffix;
    }, 16);
  }

  // Intersection observer for animations
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.layanan-card, .berita-card').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = `opacity 0.5s ease ${i*0.1}s, transform 0.5s ease ${i*0.1}s`;
    observer.observe(el);
  });
</script>
</body>
</html>



