<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tamu — SiDamkar</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root{--fire:#e8260e;--fire-deep:#8b1407;--fire-bright:#ff5733;--nav-h:64px;--radius-card:20px;--radius-sm:12px}
[data-theme="light"]{--bg:#fff8f6;--surface:#fff;--surface2:#fdf0ee;--border:rgba(232,38,14,.12);--text:#1a0a08;--text2:#7a4030;--text3:#b07060;--nav-bg:rgba(255,248,246,.95);--glow-fire:rgba(232,38,14,.25)}
[data-theme="dark"]{--bg:#0d0604;--surface:#1f0e0a;--surface2:#2a1410;--border:rgba(232,38,14,.2);--text:#ffe8e4;--text2:#c09080;--text3:#7a5040;--nav-bg:rgba(22,10,7,.92);--glow-fire:rgba(232,38,14,.35)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Sora',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse 70% 50% at 50% -10%,var(--glow-fire),transparent 65%);pointer-events:none;z-index:0}
.topnav{position:fixed;top:0;left:0;right:0;height:var(--nav-h);background:var(--nav-bg);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 24px;z-index:100}
.brand{display:flex;align-items:center;gap:9px;font-size:1rem;font-weight:800;color:var(--text);text-decoration:none}
.brand-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--fire-bright),var(--fire-deep));border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px}
.brand-title{color:var(--text);font-weight:800;letter-spacing:-.02em;white-space:nowrap}
.nav-right{display:flex;align-items:center;gap:8px}
.btn-panic-nav{padding:6px 14px;border-radius:50px;border:none;background:linear-gradient(135deg,#ff4444,#e8260e);color:#fff;font-family:'Sora',sans-serif;font-size:.72rem;font-weight:800;cursor:pointer;letter-spacing:.5px;box-shadow:0 4px 14px var(--glow-fire)}
.user-chip{display:flex;align-items:center;gap:7px;padding:5px 11px 5px 7px;border-radius:50px;background:var(--surface2);border:1px solid var(--border);font-size:.78rem;font-weight:600;color:var(--text2)}
.user-avatar{width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--fire),var(--fire-deep));display:flex;align-items:center;justify-content:center;font-size:11px;color:#fff;font-weight:800}
.role-badge{font-size:.65rem;font-weight:800;padding:2px 6px;border-radius:50px;background:rgba(232,38,14,.15);color:var(--fire-bright);letter-spacing:.5px}
.theme-btn,.btn-outline-nav{width:34px;height:34px;border-radius:50%;border:1px solid var(--border);background:var(--surface2);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:15px}
.btn-outline-nav{width:auto;padding:0 14px;border-radius:var(--radius-sm);font-family:'Sora',sans-serif;font-size:.78rem;font-weight:700;color:var(--text2);text-decoration:none}
.btn-logout{padding:6px 14px;border-radius:var(--radius-sm);border:none;background:linear-gradient(135deg,var(--fire-bright),var(--fire));color:#fff;font-family:'Sora',sans-serif;font-size:.78rem;font-weight:700;cursor:pointer}
.guest-page{padding-top:calc(var(--nav-h) + 32px);padding-bottom:48px;max-width:720px;margin:0 auto;padding-left:20px;padding-right:20px;position:relative;z-index:1;text-align:center}
.eyebrow{display:inline-flex;align-items:center;gap:6px;font-size:.7rem;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:var(--fire-bright);background:rgba(232,38,14,.1);border:1px solid rgba(232,38,14,.22);padding:5px 12px;border-radius:50px;margin-bottom:18px}
.guest-title{font-size:clamp(1.6rem,5vw,2.4rem);font-weight:900;line-height:1.2;letter-spacing:-.5px;margin-bottom:12px}
.guest-title .accent{color:var(--fire-bright)}
.guest-sub{font-size:.88rem;color:var(--text2);line-height:1.65;margin-bottom:36px;max-width:480px;margin-left:auto;margin-right:auto}
.sos-wrap{position:relative;display:flex;justify-content:center;margin-bottom:40px}
.sos-ring{position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(232,38,14,.15);animation:sosPulse 2s ease-in-out infinite}
.sos-ring:nth-child(2){width:280px;height:280px;animation-delay:.4s;opacity:.5}
@keyframes sosPulse{0%,100%{transform:scale(1);opacity:.6}50%{transform:scale(1.08);opacity:.2}}
.sos-btn{width:200px;height:200px;border-radius:50%;border:none;background:linear-gradient(145deg,#ff4444 0%,#e8260e 50%,#b81c08 100%);color:#fff;cursor:pointer;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;box-shadow:0 12px 48px rgba(232,38,14,.55),0 0 0 8px rgba(232,38,14,.12);transition:transform .2s,box-shadow .2s;position:relative;z-index:2}
.sos-btn:hover{transform:scale(1.04);box-shadow:0 16px 56px rgba(232,38,14,.65),0 0 0 12px rgba(232,38,14,.15)}
.sos-icon{font-size:2.2rem;font-weight:900;letter-spacing:2px}
.sos-label{font-size:.75rem;font-weight:800;letter-spacing:2px;text-transform:uppercase;opacity:.95}
.login-box{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-card);padding:28px 24px;box-shadow:0 8px 32px rgba(180,30,10,.08)}
.login-box p{font-size:.85rem;color:var(--text2);margin-bottom:16px}
.login-btns{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.btn-user{padding:11px 22px;border-radius:50px;border:1.5px solid var(--border);background:var(--surface);color:var(--text);font-family:'Sora',sans-serif;font-size:.85rem;font-weight:700;text-decoration:none;transition:all .2s}
.btn-user:hover{border-color:var(--fire);color:var(--fire-bright)}
.btn-admin{padding:11px 22px;border-radius:50px;border:none;background:linear-gradient(135deg,#8b1407,#5a0c04);color:#fff;font-family:'Sora',sans-serif;font-size:.85rem;font-weight:700;text-decoration:none}
.alert-success{padding:10px 14px;border-radius:var(--radius-sm);background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.25);color:#16a34a;font-size:.82rem;font-weight:600;margin-bottom:18px}
[data-theme="dark"] .alert-success{color:#4ade80}
.panic-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:500;display:flex;flex-direction:column}
.panic-modal-overlay[hidden]{display:none}
.panic-modal-full{display:flex;flex-direction:column;width:100%;height:100%;background:var(--surface)}
.panic-modal-header{display:flex;justify-content:space-between;align-items:flex-start;padding:14px 18px;border-bottom:1px solid var(--border)}
.panic-modal-header h3{font-size:1rem;font-weight:800}
.panic-modal-desc{font-size:.78rem;color:var(--text2);margin-top:4px}
.panic-modal-close{background:none;border:none;font-size:1.6rem;cursor:pointer;color:var(--text3)}
.panic-map-wrap{flex:1;min-height:0}
.panic-map-wrap .leaflet-container{height:100%;width:100%}
.panic-form-bar{display:flex;flex-wrap:wrap;gap:8px;padding:12px 14px;border-top:1px solid var(--border);align-items:center}
.panic-field{flex:1;min-width:140px}
.panic-field-sm{width:120px;flex:none}
.form-input{padding:10px 13px;border-radius:var(--radius-sm);border:1.5px solid var(--border);background:var(--surface2);color:var(--text);font-family:'Sora',sans-serif;font-size:.85rem;outline:none}
.panic-coord-display{font-size:.72rem;font-family:monospace;color:var(--fire-bright)}
.panic-submit{padding:10px 18px;border-radius:50px;border:none;background:linear-gradient(135deg,var(--fire-bright),var(--fire));color:#fff;font-family:'Sora',sans-serif;font-weight:700;cursor:pointer}
.panic-submit:disabled{opacity:.5;cursor:not-allowed}
.panic-alert{margin:0 14px 8px}
.alert-error{padding:9px 12px;border-radius:var(--radius-sm);background:rgba(232,38,14,.1);border:1px solid rgba(232,38,14,.25);color:var(--fire);font-size:.8rem}
.guest-login-text{margin-top:8px;font-size:.85rem}
.guest-login-text a{color:var(--fire-bright);font-weight:700;text-decoration:underline}
</style>
</head>
<body>

<nav class="topnav">
  <a class="brand" href="{{ route('guest.dashboard') }}">
    <div class="brand-icon">🔥</div>
    <span class="brand-title">SiDamkar</span>
  </a>
  <div class="nav-right">
    <button type="button" class="btn-panic-nav" id="openPanicNav">PANIC</button>
    <div class="user-chip">
      <div class="user-avatar">T</div>
      Tamu
      <span class="role-badge">GUEST</span>
    </div>
    <button class="theme-btn" id="themeBtn" title="Ganti tema">☀️</button>
    <form method="POST" action="{{ route('guest.exit') }}" style="margin:0">
      @csrf
      <button class="btn-logout" type="submit">Keluar</button>
    </form>
  </div>
</nav>

<main class="guest-page">
  @if(session('success'))
    <div class="alert-success">✅ {{ session('success') }}</div>
  @endif

  <div class="eyebrow">🚨 TOMBOL DARURAT</div>
  <h1 class="guest-title">Ada <span class="accent">Kebakaran?</span><br>Tekan Sekarang!</h1>
  <p class="guest-sub">Tidak perlu login. Tekan tombol merah, tandai lokasi di peta, dan laporan langsung diterima tim siaga.</p>

  <div class="sos-wrap">
    <div class="sos-ring"></div>
    <div class="sos-ring"></div>
    <button type="button" class="sos-btn" id="openPanicMain" aria-label="Tombol darurat SOS">
      <span class="sos-icon">SOS</span>
      <span class="sos-label">Darurat</span>
    </button>
  </div>

  <div class="login-box">
    <p>Punya akun? <a href="{{ route('auth.login') }}" style="color:var(--fire-bright);font-weight:600;text-decoration:none">Login di sini</a> untuk akses lebih lengkap.</p>
  </div>
</main>

@include('partials.panic-modal', ['showGuestFields' => true])
@include('partials.panic-map-script')

<script>
const html = document.documentElement;
const tBtn = document.getElementById('themeBtn');
let theme = localStorage.getItem('sidamkar-theme') || 'light';
function applyTheme(t) {
  html.setAttribute('data-theme', t);
  tBtn.textContent = t === 'dark' ? '🌙' : '☀️';
  localStorage.setItem('sidamkar-theme', t);
}
applyTheme(theme);
tBtn.addEventListener('click', () => { theme = theme === 'dark' ? 'light' : 'dark'; applyTheme(theme); });
</script>
</body>
</html>
