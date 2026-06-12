<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Siaga Kebakaran</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
:root {
  --fire:#e8260e;--fire-deep:#8b1407;--fire-bright:#ff5733;
  --fire-amber:#ff8c00;--fire-yellow:#ffc107;
  --radius-card:20px;--radius-sm:12px;--nav-h:64px;
}
[data-theme="dark"]{
  --bg:#0d0604;--surface:#1f0e0a;--surface2:#2a1410;
  --border:rgba(232,38,14,.18);--border2:rgba(255,255,255,.06);
  --text:#ffe8e4;--text2:#c09080;--text3:#7a5040;
  --glow-fire:rgba(232,38,14,.30);--glow-amber:rgba(255,140,0,.20);
  --nav-bg:rgba(22,10,7,.90);--card-shadow:0 8px 32px rgba(0,0,0,.55);
}
[data-theme="light"]{
  --bg:#fff8f6;--surface:#ffffff;--surface2:#fdf0ee;
  --border:rgba(232,38,14,.14);--border2:rgba(0,0,0,.06);
  --text:#1a0a08;--text2:#7a4030;--text3:#b07060;
  --glow-fire:rgba(232,38,14,.12);--glow-amber:rgba(255,140,0,.10);
  --nav-bg:rgba(255,248,246,.92);--card-shadow:0 8px 32px rgba(180,30,10,.10);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Sora',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;transition:background .4s,color .4s;overflow-x:hidden}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse 60% 40% at 0% 0%,var(--glow-fire) 0%,transparent 60%),radial-gradient(ellipse 50% 35% at 100% 100%,var(--glow-amber) 0%,transparent 60%);pointer-events:none;z-index:0;transition:background .4s}

/* NAV */
.topnav{position:fixed;top:0;left:0;right:0;height:var(--nav-h);background:var(--nav-bg);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 24px;z-index:100;transition:background .4s,border-color .4s;gap:12px}
.brand{display:flex;align-items:center;gap:9px;font-size:1rem;font-weight:800;letter-spacing:-.3px;color:var(--text);text-decoration:none;flex-shrink:0}
.brand-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--fire-bright),var(--fire-deep));border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;box-shadow:0 4px 14px var(--glow-fire)}
.brand span{color:var(--fire-bright)}
.nav-links{display:flex;align-items:center;gap:2px;flex:1;justify-content:center}
.nav-link{padding:6px 12px;border-radius:var(--radius-sm);font-size:.8rem;font-weight:600;color:var(--text2);text-decoration:none;transition:background .2s,color .2s;white-space:nowrap}
.nav-link:hover,.nav-link.active{background:rgba(232,38,14,.12);color:var(--fire-bright)}
.nav-right{display:flex;align-items:center;gap:8px;flex-shrink:0}
.user-chip{display:flex;align-items:center;gap:7px;padding:5px 11px 5px 7px;border-radius:50px;background:var(--surface2);border:1px solid var(--border);font-size:.78rem;font-weight:600;color:var(--text2)}
.user-avatar{width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--fire),var(--fire-deep));display:flex;align-items:center;justify-content:center;font-size:11px;color:#fff;font-weight:800}
.role-badge{font-size:.65rem;font-weight:800;padding:2px 6px;border-radius:50px;background:rgba(232,38,14,.18);color:var(--fire-bright);letter-spacing:.5px;text-transform:uppercase}
.btn-nav{padding:6px 12px;border-radius:var(--radius-sm);font-family:'Sora',sans-serif;font-size:.8rem;font-weight:700;cursor:pointer;border:1px solid var(--border);background:var(--surface2);color:var(--text2);transition:all .2s;text-decoration:none}
.btn-nav:hover{border-color:var(--fire);color:var(--fire-bright)}
.btn-logout{padding:6px 12px;border-radius:var(--radius-sm);font-family:'Sora',sans-serif;font-size:.8rem;font-weight:700;cursor:pointer;border:none;background:linear-gradient(135deg,var(--fire-bright),var(--fire));color:#fff;transition:all .2s;box-shadow:0 3px 12px var(--glow-fire)}
.btn-logout:hover{filter:brightness(1.1);transform:translateY(-1px)}
.theme-btn{width:34px;height:34px;border-radius:50%;border:1px solid var(--border);background:var(--surface2);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:15px;transition:all .2s}
.theme-btn:hover{border-color:var(--fire)}
.hamburger{display:none;flex-direction:column;gap:4px;cursor:pointer;padding:6px}
.hamburger span{display:block;width:20px;height:2px;background:var(--text);border-radius:2px;transition:all .3s}

/* PAGE */
.page{padding-top:calc(var(--nav-h) + 24px);padding-bottom:60px;padding-left:24px;padding-right:24px;max-width:1320px;margin:0 auto;position:relative;z-index:1}

/* HERO */
.hero{display:grid;grid-template-columns:1fr auto;gap:18px;align-items:stretch;margin-bottom:24px}
.hero-main{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:32px 36px;position:relative;overflow:hidden;box-shadow:var(--card-shadow)}
.hero-main::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(232,38,14,.18) 0%,transparent 70%);right:-70px;top:-70px;pointer-events:none}
.hero-eyebrow{display:inline-flex;align-items:center;gap:6px;font-size:.72rem;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--fire-bright);background:rgba(232,38,14,.12);border:1px solid rgba(232,38,14,.25);padding:4px 11px;border-radius:50px;margin-bottom:14px}
.hero-title{font-size:clamp(1.5rem,3vw,2.2rem);font-weight:900;line-height:1.15;letter-spacing:-.5px;margin-bottom:8px;color:var(--text)}
.hero-title .accent{color:var(--fire-bright)}
.hero-sub{font-size:.85rem;color:var(--text2);margin-bottom:20px;line-height:1.6}
.skill-pills{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:22px}
.pill{font-size:.75rem;font-weight:600;padding:4px 11px;border-radius:50px;border:1px solid var(--border2);background:var(--surface2);color:var(--text2);transition:all .2s}
.pill:hover{border-color:var(--fire);color:var(--fire-bright)}
.hero-actions{display:flex;gap:10px;flex-wrap:wrap}
.btn-fire{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;border-radius:50px;border:none;background:linear-gradient(135deg,var(--fire-bright) 0%,var(--fire) 55%,var(--fire-deep) 100%);color:#fff;font-family:'Sora',sans-serif;font-size:.85rem;font-weight:700;cursor:pointer;text-decoration:none;box-shadow:0 6px 20px var(--glow-fire);transition:transform .2s,box-shadow .2s,filter .2s}
.btn-fire:hover{transform:translateY(-2px);box-shadow:0 10px 28px var(--glow-fire);filter:brightness(1.08)}
.btn-outline{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:50px;border:1.5px solid var(--border);background:transparent;color:var(--text2);font-family:'Sora',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .2s}
.btn-outline:hover{border-color:var(--fire);color:var(--fire-bright);background:rgba(232,38,14,.06)}
.hero-side{display:flex;flex-direction:column;gap:12px;min-width:200px}

/* STAT CARDS */
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:18px 22px;box-shadow:var(--card-shadow);position:relative;overflow:hidden;transition:transform .2s,background .4s}
.stat-card:hover{transform:translateY(-2px)}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--fire),var(--fire-amber));opacity:.6}
.stat-label{font-size:.7rem;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--text3);margin-bottom:5px}
.stat-value{font-family:'JetBrains Mono',monospace;font-size:2rem;font-weight:700;color:var(--text);line-height:1;margin-bottom:3px;transition:color .4s}
.stat-card.critical .stat-value{color:var(--fire-bright)}
.stat-card.warning .stat-value{color:var(--fire-amber)}
.stat-card.ok .stat-value{color:#4ade80}
.stat-trend{font-size:.72rem;color:var(--text3)}
.stat-trend.up{color:#f87171}
.stat-trend.down{color:#4ade80}

/* SECTION */
.section-gap{margin-bottom:24px}
.section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
.section-title{font-size:1rem;font-weight:800;color:var(--text);display:flex;align-items:center;gap:8px}
.section-title::before{content:'';display:block;width:3px;height:16px;border-radius:2px;background:linear-gradient(180deg,var(--fire-bright),var(--fire-deep))}

/* PERIOD ROW */
.period-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
.period-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:20px 22px;box-shadow:var(--card-shadow);transition:transform .2s,background .4s}
.period-card:hover{transform:translateY(-2px)}
.period-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text3);margin-bottom:7px}
.period-num{font-family:'JetBrains Mono',monospace;font-size:2.4rem;font-weight:700;color:var(--fire-bright);line-height:1;margin-bottom:3px}
.period-sub{font-size:.75rem;color:var(--text3)}

/* MAIN GRID */
.main-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:22px;box-shadow:var(--card-shadow);transition:background .4s,border-color .4s}
.map-wrap{width:100%;height:280px;border-radius:var(--radius-sm);border:1px solid var(--border2);overflow:hidden}
.map-note{font-size:.74rem;color:var(--text3);margin-top:7px}
.chart-wrap{position:relative;height:240px}

/* FILTER */
.filter-bar{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:14px}
.filter-bar input,.filter-bar select{padding:8px 11px;border-radius:var(--radius-sm);border:1px solid var(--border);background:var(--surface2);color:var(--text);font-family:'Sora',sans-serif;font-size:.8rem;outline:none;transition:all .2s;min-width:140px}
.filter-bar input:focus,.filter-bar select:focus{border-color:var(--fire);box-shadow:0 0 0 2.5px var(--glow-fire)}
.filter-bar input::placeholder{color:var(--text3)}
.filter-bar select option{background:var(--surface)}

/* INCIDENTS GRID */
.incidents-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:14px;margin-bottom:24px}
.incident-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:18px;position:relative;overflow:hidden;box-shadow:var(--card-shadow);transition:transform .2s,box-shadow .2s,background .4s}
.incident-card:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(0,0,0,.4)}
.incident-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px}
.incident-card.dilaporkan::before{background:linear-gradient(90deg,#ef4444,#f97316)}
.incident-card.diverifikasi::before{background:linear-gradient(90deg,#3b82f6,#60a5fa)}
.incident-card.ditangani::before{background:linear-gradient(90deg,#f59e0b,#fbbf24)}
.incident-card.selesai::before{background:linear-gradient(90deg,#22c55e,#4ade80)}

/* status badge only — no priority */
.incident-badges{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
.badge{font-size:.67rem;font-weight:800;padding:3px 9px;border-radius:50px;letter-spacing:.3px;text-transform:uppercase}
.badge.dilaporkan{background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25)}
.badge.diverifikasi{background:rgba(59,130,246,.15);color:#60a5fa;border:1px solid rgba(59,130,246,.25)}
.badge.ditangani{background:rgba(234,179,8,.15);color:#facc15;border:1px solid rgba(234,179,8,.25)}
.badge.selesai{background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.25)}
.badge.severity{background:var(--surface2);color:var(--text2);border:1px solid var(--border2)}
.badge.panic{background:rgba(239,68,68,.2);color:#ff4444;border:1px solid rgba(239,68,68,.4);animation:badgePulse 2s ease-in-out infinite}
@keyframes badgePulse{0%,100%{opacity:1}50%{opacity:.6}}

.incident-title{font-size:.92rem;font-weight:700;color:var(--text);margin-bottom:7px;line-height:1.3}
.incident-meta{font-size:.76rem;color:var(--text3);line-height:1.75;margin-bottom:10px}
.incident-meta strong{color:var(--text2);font-weight:600}

/* Mini map inside card */
.card-mini-map{width:100%;height:130px;border-radius:10px;border:1px solid var(--border2);overflow:hidden;margin-bottom:10px;position:relative}
.card-mini-map .leaflet-control-zoom{display:none}
.no-coords-placeholder{width:100%;height:130px;border-radius:10px;border:1px dashed var(--border);background:var(--surface2);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;margin-bottom:10px;font-size:.75rem;color:var(--text3)}
.coords-text{font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--fire-bright);background:rgba(232,38,14,.08);padding:4px 9px;border-radius:8px;margin-bottom:8px;border:1px solid rgba(232,38,14,.18)}

/* Timeline */
.timeline{border-top:1px solid var(--border2);padding-top:9px;margin-top:4px}
.timeline-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:6px}
.tl-item{display:flex;gap:7px;margin-bottom:5px;font-size:.75rem}
.tl-dot{width:6px;height:6px;border-radius:50%;background:var(--fire);margin-top:5px;flex-shrink:0}
.tl-content{color:var(--text2);line-height:1.4}
.tl-time{color:var(--text3);font-size:.68rem}

/* Card actions */
.card-actions{display:flex;gap:6px;flex-wrap:wrap;margin-top:10px;padding-top:10px;border-top:1px solid var(--border2)}
.card-actions form{margin:0}
.action-btn{padding:5px 11px;border-radius:8px;font-family:'Sora',sans-serif;font-size:.7rem;font-weight:700;cursor:pointer;border:1px solid var(--border);background:var(--surface2);color:var(--text2);transition:all .2s}
.action-btn:hover{border-color:var(--fire);color:var(--fire-bright)}
.action-btn.primary{background:linear-gradient(135deg,var(--fire-bright),var(--fire));border-color:transparent;color:#fff}
.action-btn.primary:hover{filter:brightness(1.1)}

/* VOLUNTEERS */
.volunteers-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px;margin-bottom:24px}
.vol-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:18px;display:flex;gap:12px;align-items:flex-start;box-shadow:var(--card-shadow);transition:transform .2s,background .4s}
.vol-card:hover{transform:translateY(-2px)}
.vol-avatar{width:42px;height:42px;border-radius:11px;background:linear-gradient(135deg,var(--fire),var(--fire-deep));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1rem;color:#fff;flex-shrink:0}
.vol-name{font-size:.88rem;font-weight:700;color:var(--text);margin-bottom:3px}
.vol-meta{font-size:.74rem;color:var(--text3);line-height:1.5}
.vol-status{display:inline-flex;align-items:center;gap:4px;font-size:.65rem;font-weight:800;padding:3px 8px;border-radius:50px;margin-top:5px;text-transform:uppercase;letter-spacing:.4px}
.vol-status.on{background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.25)}
.vol-status.off{background:rgba(100,116,139,.12);color:#94a3b8;border:1px solid rgba(100,116,139,.2)}
.vol-status::before{content:'●';font-size:7px}

/* BOTTOM GRID */
.bottom-grid{display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:24px}
.contact-list{display:flex;flex-direction:column;gap:9px}
.contact-item{display:flex;align-items:center;justify-content:space-between;padding:11px 14px;background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius-sm);transition:border-color .2s}
.contact-item:hover{border-color:var(--fire)}
.contact-name{font-size:.82rem;font-weight:700;color:var(--text)}
.contact-number{font-family:'JetBrains Mono',monospace;font-size:.88rem;font-weight:700;color:var(--fire-bright)}
.edu-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:11px}
.edu-card{background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius-sm);padding:15px;transition:border-color .2s,transform .2s}
.edu-card:hover{border-color:var(--fire);transform:translateY(-2px)}
.edu-icon{font-size:1.4rem;margin-bottom:7px}
.edu-title{font-size:.8rem;font-weight:700;color:var(--text);margin-bottom:5px}
.edu-text{font-size:.72rem;color:var(--text3);line-height:1.6}

/* FORM */
.report-wrap{display:grid;grid-template-columns:1fr 1.5fr;gap:16px;margin-bottom:24px}
.report-info{padding:28px}
.report-info h2{font-size:1.3rem;font-weight:800;margin-bottom:10px;color:var(--text);line-height:1.3}
.report-info p{font-size:.82rem;color:var(--text2);line-height:1.65;margin-bottom:8px}
.form-card{padding:24px}
.form-label{display:block;font-size:.74rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:5px;margin-top:12px}
.form-label:first-of-type{margin-top:0}
.form-input{width:100%;padding:10px 13px;border-radius:var(--radius-sm);border:1.5px solid var(--border);background:var(--surface2);color:var(--text);font-family:'Sora',sans-serif;font-size:.83rem;outline:none;transition:all .2s}
.form-input:focus{border-color:var(--fire);box-shadow:0 0 0 3px var(--glow-fire)}
.form-input::placeholder{color:var(--text3)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:11px}
.check-label{display:flex;align-items:center;gap:8px;font-size:.81rem;color:var(--text2);cursor:pointer;margin-top:10px}
.coord-note{font-size:.73rem;color:var(--text3);margin-top:5px}
.coord-note span{color:var(--fire-bright);font-family:'JetBrains Mono',monospace}

/* EXPORT BAR */
.export-bar{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:14px 22px;display:flex;align-items:center;gap:11px;flex-wrap:wrap;margin-bottom:22px;box-shadow:var(--card-shadow)}
.export-bar input,.export-bar select{padding:7px 11px;border-radius:var(--radius-sm);border:1px solid var(--border);background:var(--surface2);color:var(--text);font-family:'Sora',sans-serif;font-size:.8rem;outline:none;transition:border-color .2s}
.export-bar input:focus,.export-bar select:focus{border-color:var(--fire)}

/* ALERTS */
.alert-success{padding:10px 13px;border-radius:var(--radius-sm);background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.25);color:#4ade80;font-size:.81rem;font-weight:600;margin-bottom:14px}
.alert-error{padding:10px 13px;border-radius:var(--radius-sm);background:rgba(232,38,14,.12);border:1px solid rgba(232,38,14,.25);color:var(--fire-bright);font-size:.81rem;font-weight:600;margin-bottom:14px}

/* REALTIME NOTIF */
.realtime-notif{position:fixed;right:18px;bottom:18px;z-index:500;max-width:320px;background:var(--surface);border:1px solid var(--border);border-left:4px solid var(--fire-bright);border-radius:var(--radius-sm);padding:12px 15px;font-size:.81rem;color:var(--text);box-shadow:0 16px 40px rgba(0,0,0,.5);display:flex;align-items:center;gap:9px}

/* SCROLL ANIM */
[data-animate]{opacity:0;transform:translateY(18px);transition:opacity .5s ease,transform .5s ease}
[data-animate].visible{opacity:1;transform:translateY(0)}

/* RESPONSIVE */
@media(max-width:1100px){.main-grid{grid-template-columns:1fr}.period-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:860px){.hero{grid-template-columns:1fr}.hero-side{flex-direction:row;flex-wrap:wrap;min-width:unset}.hero-side .stat-card{flex:1;min-width:120px}.bottom-grid{grid-template-columns:1fr}.edu-grid{grid-template-columns:1fr}.report-wrap{grid-template-columns:1fr}.nav-links{display:none}.hamburger{display:flex}.page{padding-left:14px;padding-right:14px}}
@media(max-width:540px){.period-row{grid-template-columns:1fr 1fr}.topnav{padding:0 14px}}
</style>
</head>
<body>

<div id="notifikasiRealtime" class="realtime-notif" hidden>
  🔥 <span id="notifText"></span>
</div>

<!-- NAV -->
<nav class="topnav">
  <a class="brand" href="#dashboard">
    <div class="brand-icon">🔥</div>
    Siaga <span>Kebakaran</span>
  </a>
  <div class="nav-links" id="navLinks">
    <a class="nav-link active" href="#dashboard">Dashboard</a>
    <a class="nav-link" href="#peta">Peta</a>
    <a class="nav-link" href="#laporan">Lapor</a>
    <a class="nav-link" href="#insiden">Insiden</a>
    <a class="nav-link" href="#relawan">Relawan</a>
    <a class="nav-link" href="#edukasi">Edukasi</a>
    @if(!empty($isAdmin))
      <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
    @else
      <a class="nav-link" href="{{ route('user.dashboard') }}">User</a>
    @endif
  </div>
  <div class="nav-right">
    <div class="user-chip">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      {{ auth()->user()->name }}
      <span class="role-badge">{{ strtoupper(auth()->user()->role) }}</span>
    </div>
    <button class="theme-btn" id="themeBtn" title="Ganti tema">🌙</button>
    <form method="POST" action="{{ route('auth.logout') }}" style="margin:0">
      @csrf
      <button class="btn-logout" type="submit">Logout</button>
    </form>
  </div>
  <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
</nav>

<main class="page">

  <!-- HERO -->
  <section id="dashboard" class="section-gap">
    <div class="hero" data-animate>
      <div class="hero-main">
        <div class="hero-eyebrow">🔥 Prototype Tanggap Darurat</div>
        <h1 class="hero-title">Monitoring Kebakaran<br><span class="accent">Lingkungan Padat</span> Penduduk</h1>
        <p class="hero-sub">Sistem siaga real-time untuk koordinasi warga, relawan, dan tim damkar secara cepat dan terorganisir.</p>
        <div class="skill-pills">
          <span class="pill">⚡ Pelaporan Cepat</span>
          <span class="pill">📍 Status Tanggap</span>
          <span class="pill">🔍 Data Risiko</span>
          <span class="pill">🚨 Edukasi Evakuasi</span>
        </div>
        <div class="hero-actions">
          <a class="btn-fire" href="#laporan">🔥 Kirim Laporan</a>
          @if(!empty($isAdmin))
            <form method="POST" action="{{ route('fire.simulate') }}" style="margin:0">
              @csrf<input type="hidden" name="count" value="5">
              <button class="btn-outline" type="submit">⚙️ Mode Simulasi</button>
            </form>
            <a class="btn-outline" href="{{ route('fire.report.pdf') }}">📄 Ekspor PDF</a>
          @endif
          <a class="btn-outline" href="{{ url('/api/fire/incidents') }}" target="_blank">🔗 API</a>
        </div>
      </div>
      <div class="hero-side">
        <div class="stat-card critical">
          <div class="stat-label">Total Laporan</div>
          <div class="stat-value">{{ $stats['total_reports'] }}</div>
          <div class="stat-trend up">↑ Semua periode</div>
        </div>
        <div class="stat-card warning">
          <div class="stat-label">Level Kritis</div>
          <div class="stat-value">{{ $stats['critical_reports'] }}</div>
          <div class="stat-trend">Keparahan tinggi</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Aktif Ditangani</div>
          <div class="stat-value">{{ $stats['active_reports'] }}</div>
          <div class="stat-trend">Dalam penanganan</div>
        </div>
        <div class="stat-card ok">
          <div class="stat-label">Selesai</div>
          <div class="stat-value">{{ $stats['resolved_reports'] }}</div>
          <div class="stat-trend down">Terselesaikan</div>
        </div>
      </div>
    </div>
  </section>

  <!-- PERIOD -->
  <section class="section-gap" data-animate>
    <div class="period-row">
      <div class="period-card">
        <div class="period-label">📅 Harian</div>
        <div class="period-num">{{ $ringkasanPeriode['harian'] }}</div>
        <div class="period-sub">insiden hari ini</div>
      </div>
      <div class="period-card">
        <div class="period-label">📆 Mingguan</div>
        <div class="period-num">{{ $ringkasanPeriode['mingguan'] }}</div>
        <div class="period-sub">insiden 7 hari</div>
      </div>
      <div class="period-card">
        <div class="period-label">🗓️ Bulanan</div>
        <div class="period-num">{{ $ringkasanPeriode['bulanan'] }}</div>
        <div class="period-sub">insiden 30 hari</div>
      </div>
      <div class="period-card">
        <div class="period-label" style="color:#4ade80">✅ Selesai</div>
        <div class="period-num" style="color:#4ade80">{{ $stats['resolved_reports'] }}</div>
        <div class="period-sub">laporan selesai</div>
      </div>
    </div>
  </section>

  <!-- MAP + CHART -->
  <section id="peta" class="section-gap" data-animate>
    <div class="main-grid">
      <div class="card">
        <div class="section-head">
          <div class="section-title">Peta Titik Kejadian</div>
        </div>
        <div class="map-wrap" id="incidentMap"></div>
        <p class="map-note">💡 Klik peta untuk memilih koordinat saat membuat laporan baru.</p>
      </div>
      <div class="card">
        <div class="section-head">
          <div class="section-title">{{ $judulTren }}</div>
          <div style="display:flex;gap:5px">
            <a class="btn-outline" style="padding:4px 10px;font-size:.72rem" href="?periode=harian">Harian</a>
            <a class="btn-outline" style="padding:4px 10px;font-size:.72rem" href="?periode=mingguan">Mingguan</a>
            <a class="btn-outline" style="padding:4px 10px;font-size:.72rem;background:rgba(232,38,14,.1);border-color:var(--fire);color:var(--fire-bright)" href="?periode=bulanan">Bulanan</a>
          </div>
        </div>
        <div class="chart-wrap"><canvas id="incidentTrendChart"></canvas></div>
      </div>
    </div>
  </section>

  <!-- INCIDENTS -->
  <section id="insiden" class="section-gap" data-animate>
    <div class="section-head">
      <div class="section-title">Insiden Terbaru</div>
    </div>

    <form class="filter-bar" method="GET" action="{{ !empty($isAdmin) ? route('admin.dashboard') : route('user.dashboard') }}">
      <input type="text" name="q" placeholder="🔍 Cari lokasi / pelapor..." value="{{ $filters['q'] ?? '' }}">
      <select name="periode">
        <option value="harian"   @selected(($filters['periode']??'')==='harian')>Harian</option>
        <option value="mingguan" @selected(($filters['periode']??'')==='mingguan')>Mingguan</option>
        <option value="bulanan"  @selected(($filters['periode']??'bulanan')==='bulanan')>Bulanan</option>
      </select>
      <select name="status">
        <option value="">Semua Status</option>
        @foreach(['Dilaporkan','Diverifikasi','Dalam Penanganan','Selesai'] as $s)
          <option value="{{ $s }}" @selected(($filters['status']??'')===$s)>{{ $s }}</option>
        @endforeach
      </select>
      <button class="btn-fire" type="submit" style="padding:8px 16px;font-size:.8rem">Filter</button>
      <a class="btn-outline" style="padding:8px 14px;font-size:.8rem" href="{{ !empty($isAdmin) ? route('admin.dashboard') : route('user.dashboard') }}">Reset</a>
    </form>

    <div class="export-bar">
      <span style="font-size:.78rem;font-weight:700;color:var(--text2)">📄 Ekspor PDF:</span>
      <form method="GET" action="{{ route('fire.report.pdf') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0">
        <input type="date" name="start_date" value="{{ now()->startOfMonth()->toDateString() }}">
        <input type="date" name="end_date" value="{{ now()->endOfMonth()->toDateString() }}">
        <select name="doc_status">
          <option value="FINAL">Dokumen FINAL</option>
          <option value="DRAFT">Dokumen DRAFT</option>
        </select>
        <button class="btn-outline" type="submit" style="padding:6px 13px;font-size:.78rem">Export</button>
      </form>
    </div>

    @if(session('success'))
      <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="incidents-grid">
      @forelse($incidents as $incident)
        @php
          $sc = match($incident->status){
            'Selesai'=>'selesai','Dalam Penanganan'=>'ditangani',
            'Diverifikasi'=>'diverifikasi',default=>'dilaporkan'
          };
          $isPanic = str_contains(strtolower($incident->description ?? ''), '[panic]');
        @endphp
        <article class="incident-card {{ $sc }}">
          <div class="incident-badges">
            <span class="badge {{ $sc }}">{{ $incident->status }}</span>
            <span class="badge severity">{{ $incident->severity_level }}</span>
            @if($isPanic)<span class="badge panic">🚨 PANIC</span>@endif
          </div>
          <div class="incident-title">📍 {{ $incident->location }}</div>

          {{-- Mini map per card --}}
          @if($incident->latitude && $incident->longitude)
            <div class="coords-text">{{ number_format($incident->latitude,5) }}, {{ number_format($incident->longitude,5) }}</div>
            <div class="card-mini-map" id="minimap-{{ $incident->id }}"
                 data-lat="{{ $incident->latitude }}"
                 data-lng="{{ $incident->longitude }}"
                 data-label="{{ addslashes($incident->location) }}"></div>
          @else
            <div class="no-coords-placeholder">
              <span style="font-size:1.4rem">📍</span>
              <span>Koordinat belum tersedia</span>
            </div>
          @endif

          <div class="incident-meta">
            <strong>Sumber:</strong> {{ $incident->source_risk }} &nbsp;·&nbsp;
            <strong>LPG:</strong> {{ $incident->near_lpg ? '⚠️ Dekat' : 'Aman' }}<br>
            <strong>Pelapor:</strong> {{ $incident->reporter_name }} · {{ $incident->phone }}<br>
            <strong>Waktu:</strong> {{ $incident->occurred_at?->format('d M Y H:i') }}
          </div>
          <p style="font-size:.75rem;color:var(--text3);margin-bottom:8px;line-height:1.5">{{ Str::limit($incident->description, 80) }}</p>

          <div class="timeline">
            <div class="timeline-label">Timeline</div>
            @foreach($incident->timelines as $tl)
              <div class="tl-item">
                <div class="tl-dot"></div>
                <div>
                  <div class="tl-content">{{ $tl->status }} — {{ $tl->note }}</div>
                  <div class="tl-time">{{ $tl->changed_at?->format('d/m H:i') }}</div>
                </div>
              </div>
            @endforeach
          </div>

          @if(!empty($isAdmin))
            <div class="card-actions">
              <form method="POST" action="{{ route('fire.status.update', $incident) }}">
                @csrf<input type="hidden" name="status" value="Diverifikasi">
                <button class="action-btn" type="submit">Verifikasi</button>
              </form>
              <form method="POST" action="{{ route('fire.status.update', $incident) }}">
                @csrf<input type="hidden" name="status" value="Dalam Penanganan">
                <button class="action-btn" type="submit">Tangani</button>
              </form>
              <form method="POST" action="{{ route('fire.status.update', $incident) }}">
                @csrf<input type="hidden" name="status" value="Selesai">
                <button class="action-btn primary" type="submit">✓ Selesai</button>
              </form>
            </div>
          @else
            <p style="font-size:.72rem;color:var(--text3);margin-top:9px">Aksi status hanya untuk admin.</p>
          @endif
        </article>
      @empty
        <div class="incident-card" style="grid-column:1/-1;text-align:center;padding:40px">
          <div style="font-size:2rem;margin-bottom:10px">🔥</div>
          <div style="font-weight:700;color:var(--text);margin-bottom:5px">Belum ada laporan</div>
          <div style="font-size:.81rem;color:var(--text3)">Gunakan form laporan untuk mengisi data insiden pertama.</div>
        </div>
      @endforelse
    </div>
  </section>

  <!-- LAPORAN FORM -->
  <section id="laporan" class="section-gap" data-animate>
    <div class="section-head"><div class="section-title">Form Laporan Kebakaran</div></div>
    <div class="report-wrap">
      <div class="card report-info">
        <h2>Laporkan<br>Insiden<br><span style="color:var(--fire-bright)">Sekarang</span></h2>
        <p>Isi data secepat mungkin agar tim tanggap dapat bergerak menuju lokasi kejadian.</p>
        <p>Klik peta di atas untuk menentukan koordinat lokasi secara akurat.</p>
        <div style="margin-top:18px;padding:13px;background:var(--surface2);border-radius:var(--radius-sm);border:1px solid var(--border)">
          <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:7px">Nomor Darurat</div>
          @foreach($contacts as $c)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid var(--border2)">
              <span style="font-size:.8rem;font-weight:600;color:var(--text)">{{ $c['label'] }}</span>
              <span style="font-family:'JetBrains Mono',monospace;font-size:.88rem;font-weight:700;color:var(--fire-bright)">{{ $c['number'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
      <div class="card form-card">
        @if($errors->any())
          <div class="alert-error">⚠️ {{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('fire.report') }}">
          @csrf
          <div class="form-row">
            <div>
              <label class="form-label">Nama Pelapor</label>
              <input class="form-input" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Nama lengkap" required>
            </div>
            <div>
              <label class="form-label">Nomor HP</label>
              <input class="form-input" name="phone" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx" required>
            </div>
          </div>
          <label class="form-label">Lokasi Kejadian</label>
          <input class="form-input" name="location" value="{{ old('location') }}" placeholder="Gang / RT / blok terdekat" required>
          <div class="form-row" style="margin-top:12px">
            <div>
              <label class="form-label">Level Keparahan</label>
              <select class="form-input" name="severity_level" required>
                <option value="">Pilih level</option>
                @foreach(['Rendah','Sedang','Tinggi','Kritis'] as $l)
                  <option value="{{ $l }}" @selected(old('severity_level')===$l)>{{ $l }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="form-label">Sumber Risiko</label>
              <select class="form-input" name="source_risk" required>
                <option value="">Pilih sumber</option>
                @foreach(['Listrik','Gas','Dapur','Pembakaran Sampah','Lainnya'] as $r)
                  <option value="{{ $r }}" @selected(old('source_risk')===$r)>{{ $r }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <label class="check-label">
            <input type="checkbox" name="near_lpg" value="1" @checked(old('near_lpg'))>
            Lokasi dekat penyimpanan / tabung LPG
          </label>
          <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
          <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
          <p class="coord-note">📍 Koordinat: <span id="coordText">{{ old('latitude') && old('longitude') ? old('latitude').', '.old('longitude') : 'Belum dipilih — klik peta di atas' }}</span></p>
          <label class="form-label" style="margin-top:12px">Waktu Kejadian</label>
          <input class="form-input" type="datetime-local" name="occurred_at" value="{{ old('occurred_at') }}" required>
          <label class="form-label" style="margin-top:12px">Deskripsi Singkat</label>
          <textarea class="form-input" name="description" rows="3" placeholder="Ceritakan situasi secara singkat..." required>{{ old('description') }}</textarea>
          <button class="btn-fire" type="submit" style="margin-top:16px;width:100%;justify-content:center">🔥 Kirim Laporan</button>
        </form>
      </div>
    </div>
  </section>

  <!-- VOLUNTEERS -->
  <section id="relawan" class="section-gap" data-animate>
    <div class="section-head"><div class="section-title">Panel Relawan</div></div>
    <div class="volunteers-grid">
      @forelse($volunteers as $vol)
        <div class="vol-card">
          <div class="vol-avatar">{{ strtoupper(substr($vol->name,0,1)) }}</div>
          <div>
            <div class="vol-name">{{ $vol->name }}</div>
            <div class="vol-meta">📞 {{ $vol->phone }}<br>📍 {{ $vol->coverage_area }}@if($vol->notes)<br>📝 {{ $vol->notes }}@endif</div>
            <span class="vol-status {{ $vol->on_duty?'on':'off' }}">{{ $vol->on_duty?'On Duty':'Standby' }}</span>
          </div>
        </div>
      @empty
        <div class="card" style="grid-column:1/-1;text-align:center;padding:28px">
          <div style="font-size:1.7rem;margin-bottom:7px">👥</div>
          <div style="color:var(--text3);font-size:.82rem">Belum ada data relawan.</div>
        </div>
      @endforelse
    </div>
  </section>

  <!-- BOTTOM -->
  <section id="edukasi" class="section-gap" data-animate>
    <div class="bottom-grid">
      <div class="card">
        <div class="section-head" style="margin-bottom:12px"><div class="section-title">Nomor Darurat</div></div>
        <div class="contact-list">
          @foreach($contacts as $c)
            <div class="contact-item">
              <span class="contact-name">{{ $c['label'] }}</span>
              <span class="contact-number">{{ $c['number'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
      <div class="card">
        <div class="section-head" style="margin-bottom:12px"><div class="section-title">Edukasi Siaga</div></div>
        <div class="edu-grid">
          <div class="edu-card"><div class="edu-icon">🛑</div><div class="edu-title">Pencegahan Harian</div><div class="edu-text">Matikan kompor & regulator. Cek kabel bertumpuk. Simpan APAR di titik strategis.</div></div>
          <div class="edu-card"><div class="edu-icon">🏃</div><div class="edu-title">Prosedur Evakuasi</div><div class="edu-text">Bunyikan alarm, teriak "API!". Prioritaskan lansia & anak. Berkumpul di titik aman RW.</div></div>
          <div class="edu-card"><div class="edu-icon">🚀</div><div class="edu-title">Rencana Pengembangan</div><div class="edu-text">Peta titik rawan per gang. Notifikasi WhatsApp relawan. Command center kelurahan.</div></div>
        </div>
      </div>
    </div>
  </section>
</main>

<footer style="text-align:center;padding:18px;font-size:.75rem;color:var(--text3);border-top:1px solid var(--border2)">
  Prototype Kebakaran Permukiman Padat · © {{ date('Y') }} Sistem Siaga Kebakaran
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
window.fireMapPoints    = @json($mapPoints);
window.latestIncidentId = @json($latestIncidentId);
window.incidentTrend    = { labels: @json($trendLabels), data: @json($trendData) };

// Theme
const html = document.documentElement;
const tBtn = document.getElementById('themeBtn');
let theme  = localStorage.getItem('siaga-theme') || 'dark';
function applyTheme(t){
  html.setAttribute('data-theme',t);
  tBtn.textContent = t==='dark'?'🌙':'☀️';
  localStorage.setItem('siaga-theme',t);
  if(window._chart){
    const c=t==='dark'?'rgba(255,232,228,.6)':'rgba(26,10,8,.6)';
    window._chart.options.scales.x.ticks.color=c;
    window._chart.options.scales.y.ticks.color=c;
    window._chart.options.scales.x.grid.color=t==='dark'?'rgba(255,255,255,.05)':'rgba(0,0,0,.06)';
    window._chart.options.scales.y.grid.color=t==='dark'?'rgba(255,255,255,.05)':'rgba(0,0,0,.06)';
    window._chart.update();
  }
}
applyTheme(theme);
tBtn.addEventListener('click',()=>{ theme=theme==='dark'?'light':'dark'; applyTheme(theme); });

// Hamburger
document.getElementById('hamburger').addEventListener('click',()=>{
  const nl=document.getElementById('navLinks');
  const open=nl.getAttribute('data-open')==='1';
  nl.setAttribute('data-open',open?'0':'1');
  Object.assign(nl.style,open
    ?{display:''}
    :{display:'flex',flexDirection:'column',position:'fixed',top:'64px',left:'0',right:'0',background:'var(--nav-bg)',padding:'12px 18px',borderBottom:'1px solid var(--border)',backdropFilter:'blur(20px)',zIndex:'99',gap:'4px'}
  );
});

// Scroll animations
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{ if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);} });
},{threshold:.08});
document.querySelectorAll('[data-animate]').forEach(el=>obs.observe(el));

// Main chart
const ctx=document.getElementById('incidentTrendChart');
if(ctx && window.incidentTrend){
  const tc=theme==='dark'?'rgba(255,232,228,.6)':'rgba(26,10,8,.6)';
  const gc=theme==='dark'?'rgba(255,255,255,.05)':'rgba(0,0,0,.06)';
  window._chart=new Chart(ctx,{
    type:'line',
    data:{
      labels:window.incidentTrend.labels,
      datasets:[{label:'Laporan',data:window.incidentTrend.data,borderColor:'#ff5733',backgroundColor:'rgba(232,38,14,.15)',borderWidth:2.5,tension:.4,fill:true,pointBackgroundColor:'#ff5733',pointRadius:3,pointHoverRadius:6}]
    },
    options:{
      responsive:true,maintainAspectRatio:false,
      plugins:{legend:{display:false}},
      scales:{
        x:{ticks:{color:tc,font:{family:'Sora',size:11}},grid:{color:gc}},
        y:{beginAtZero:true,ticks:{color:tc,precision:0,font:{family:'Sora',size:11}},grid:{color:gc}}
      }
    }
  });
}

// Main map
const mapEl=document.getElementById('incidentMap');
if(mapEl){
  const map=L.map('incidentMap').setView([-6.2088,106.8456],15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'© OSM'}).addTo(map);
  (window.fireMapPoints||[]).forEach(p=>{
    L.marker([p.lat,p.lng]).addTo(map).bindPopup(`<strong>${p.label}</strong><br>${p.severity}`);
  });
  const latIn=document.getElementById('latitude');
  const lngIn=document.getElementById('longitude');
  const coordTxt=document.getElementById('coordText');
  let marker=null;
  const setCoord=(lat,lng)=>{
    latIn.value=lat.toFixed(7); lngIn.value=lng.toFixed(7);
    if(coordTxt) coordTxt.textContent=`${lat.toFixed(5)}, ${lng.toFixed(5)}`;
  };
  const eLat=parseFloat(latIn?.value||'');
  const eLng=parseFloat(lngIn?.value||'');
  if(!isNaN(eLat)&&!isNaN(eLng)){marker=L.marker([eLat,eLng]).addTo(map);map.setView([eLat,eLng],16);setCoord(eLat,eLng);}
  map.on('click',e=>{
    if(marker) marker.setLatLng(e.latlng); else marker=L.marker(e.latlng).addTo(map);
    setCoord(e.latlng.lat,e.latlng.lng);
  });
}

// Mini maps per incident card
document.querySelectorAll('.card-mini-map').forEach(el=>{
  const lat=parseFloat(el.dataset.lat);
  const lng=parseFloat(el.dataset.lng);
  const lbl=el.dataset.label||'Lokasi';
  if(isNaN(lat)||isNaN(lng)) return;
  const m=L.map(el,{zoomControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,touchZoom:false,attributionControl:false}).setView([lat,lng],16);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(m);
  L.marker([lat,lng]).addTo(m).bindPopup(`<strong>${lbl}</strong>`).openPopup();
  // click mini map → open google maps
  el.style.cursor='pointer';
  el.addEventListener('click',()=>{window.open(`https://www.google.com/maps?q=${lat},${lng}`,'_blank');});
});

// Realtime polling
const notifWrap=document.getElementById('notifikasiRealtime');
const notifText=document.getElementById('notifText');
let lastId=Number(window.latestIncidentId||0);
const showNotif=msg=>{ if(!notifWrap) return; notifText.textContent=msg; notifWrap.hidden=false; setTimeout(()=>{notifWrap.hidden=true;},5500); };
const poll=async()=>{
  try{
    const r=await fetch('/api/fire/incidents',{headers:{Accept:'application/json'}});
    if(!r.ok) return;
    const data=await r.json();
    if(!data.length) return;
    const nId=Number(data[0].id);
    if(lastId>0&&nId>lastId){showNotif('Ada laporan kebakaran baru! Halaman akan dimuat ulang...');setTimeout(()=>location.reload(),1400);}
    if(nId>lastId) lastId=nId;
  }catch{}
};
if(lastId>0) setInterval(poll,15000);
</script>
</body>
</html>