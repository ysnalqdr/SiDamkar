<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — SiDamkar</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --fire:        #e8260e;
  --fire-deep:   #b81c08;
  --fire-bright: #ff5733;
  --fire-amber:  #ff8c00;
  --ov-grad: linear-gradient(145deg, #e8260e 0%, #c0200c 45%, #8b1407 100%);
  --radius: 28px;
}

[data-theme="light"] {
  --page-bg:      #fff5f5;
  --page-glow1:   rgba(232,38,14,.15);
  --page-glow2:   rgba(255,140,0,.10);
  --panel-bg:     #ffffff;
  --panel-shadow: 0 32px 80px rgba(180,30,10,.22), 0 0 0 1px rgba(232,38,14,.12);
  --text-heading: #1a0a08;
  --text-muted:   #9a6050;
  --input-bg:     #fdf0ee;
  --input-border: #f8d0c8;
  --input-focus:  0 0 0 2.5px var(--fire);
  --social-border:#f0ccc8;
  --social-bg:    #ffffff;
  --or-color:     #b07060;
  --check-color:  #7a4030;
  --forgot-color: var(--fire);
}

[data-theme="dark"] {
  --page-bg:      #120605;
  --page-glow1:   rgba(232,38,14,.20);
  --page-glow2:   rgba(255,140,0,.12);
  --panel-bg:     #1e0c09;
  --panel-shadow: 0 32px 80px rgba(0,0,0,.70), 0 0 0 1px rgba(232,38,14,.18);
  --text-heading: #ffe8e4;
  --text-muted:   #a07060;
  --input-bg:     #2c1210;
  --input-border: #4a1e18;
  --input-focus:  0 0 0 2.5px var(--fire-bright);
  --social-border:#3a1a14;
  --social-bg:    #2c1210;
  --or-color:     #7a5048;
  --check-color:  #c09080;
  --forgot-color: var(--fire-bright);
}

html, body {
  height: 100%;
  font-family: 'Sora', sans-serif;
  background: var(--page-bg);
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  transition: background .4s;
}

body::before {
  content: '';
  position: fixed;
  inset: 0;
  background:
    radial-gradient(ellipse 65% 55% at 10% 20%, var(--page-glow1) 0%, transparent 70%),
    radial-gradient(ellipse 55% 45% at 90% 80%, var(--page-glow2) 0%, transparent 65%),
    radial-gradient(ellipse 40% 35% at 50% 50%, rgba(232,38,14,.06) 0%, transparent 70%);
  pointer-events: none;
  transition: background .4s;
}

/* ── Theme toggle ── */
.theme-toggle-wrap {
  position: fixed;
  top: 18px; right: 18px;
  z-index: 999;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
}
.theme-toggle {
  width: 50px; height: 28px;
  background: var(--input-bg);
  border: 1.5px solid var(--input-border);
  border-radius: 50px;
  cursor: pointer;
  display: flex;
  align-items: center;
  padding: 3px;
  transition: background .3s, border-color .3s;
}
.toggle-knob {
  width: 20px; height: 20px;
  border-radius: 50%;
  background: var(--fire);
  transition: transform .3s cubic-bezier(.4,0,.2,1), background .3s;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  flex-shrink: 0;
}
[data-theme="light"] .toggle-knob { transform: translateX(22px); background: var(--fire-amber); }
.theme-label {
  font-size: .62rem;
  font-weight: 700;
  color: var(--text-muted);
  letter-spacing: 1px;
  text-transform: uppercase;
  transition: color .4s;
}

/* ── Auth wrapper ── */
.auth-wrap {
  position: relative;
  width: min(780px, 96vw);
  height: 490px;
  border-radius: var(--radius);
  overflow: hidden;
  box-shadow: var(--panel-shadow);
  transition: box-shadow .4s;
}

.forms-container {
  position: absolute;
  inset: 0;
  display: flex;
}

.form-panel {
  width: 50%;
  flex-shrink: 0;
  background: var(--panel-bg);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 38px 44px;
  transition: opacity .4s ease .1s, background .4s;
}

#panel-login  { order: 1; }
#panel-signup { order: 2; }

.form-panel h2 {
  font-size: 1.5rem;
  font-weight: 800;
  color: var(--text-heading);
  margin-bottom: 20px;
  letter-spacing: -.5px;
  align-self: flex-start;
  transition: color .4s;
}
.form-panel h2 span { color: var(--fire); }
[data-theme="dark"] .form-panel h2 span { color: var(--fire-bright); }

/* Demo info box */
.demo-info {
  width: 100%;
  background: rgba(232,38,14,.10);
  border: 1px solid rgba(232,38,14,.25);
  border-radius: 10px;
  padding: 8px 12px;
  font-size: .78rem;
  color: var(--text-muted);
  margin-bottom: 14px;
  line-height: 1.5;
}
[data-theme="dark"] .demo-info { background: rgba(232,38,14,.12); border-color: rgba(232,38,14,.30); color: #c09080; }
.demo-info strong { color: var(--fire-bright); }

/* Inputs */
.form-panel input[type="text"],
.form-panel input[type="email"],
.form-panel input[type="password"] {
  width: 100%;
  padding: 12px 16px;
  border: 1.5px solid var(--input-border);
  border-radius: 12px;
  background: var(--input-bg);
  color: var(--text-heading);
  font-family: 'Sora', sans-serif;
  font-size: .88rem;
  margin-bottom: 10px;
  outline: none;
  transition: box-shadow .2s, border-color .2s, background .4s, color .4s;
}
.form-panel input:focus {
  box-shadow: var(--input-focus);
  border-color: var(--fire);
}
[data-theme="dark"] .form-panel input:focus { border-color: var(--fire-bright); }
.form-panel input::placeholder { color: var(--text-muted); }

/* Password wrap */
.input-wrap { position: relative; width: 100%; }
.input-wrap input { padding-right: 44px !important; }
.eye-btn {
  position: absolute;
  right: 13px; top: 50%;
  transform: translateY(-58%);
  background: none; border: none;
  cursor: pointer; padding: 4px;
  color: var(--text-muted);
  display: flex; align-items: center;
  transition: color .2s;
}
.eye-btn:hover { color: var(--fire); }
[data-theme="dark"] .eye-btn:hover { color: var(--fire-bright); }
.eye-btn svg { width: 17px; height: 17px; display: block; }

/* Row remember */
.row-check {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
  font-size: .79rem;
  color: var(--check-color);
  transition: color .4s;
}
.row-check label { display: flex; align-items: center; gap: 6px; cursor: pointer; }
.row-check a { color: var(--forgot-color); text-decoration: none; font-weight: 600; }

/* Buttons */
.btn-primary {
  width: 100%;
  padding: 13px;
  border: none;
  border-radius: 50px;
  background: linear-gradient(135deg, var(--fire-bright) 0%, var(--fire) 55%, var(--fire-deep) 100%);
  color: #fff;
  font-family: 'Sora', sans-serif;
  font-size: .95rem;
  font-weight: 700;
  cursor: pointer;
  letter-spacing: .3px;
  margin-bottom: 14px;
  box-shadow: 0 6px 20px rgba(232,38,14,.40);
  transition: transform .15s, box-shadow .2s, filter .2s;
}
.btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 28px rgba(232,38,14,.55); filter: brightness(1.08); }
.btn-primary:active { transform: translateY(0); }

.or-line { font-size: .77rem; color: var(--or-color); margin-bottom: 12px; transition: color .4s; }

.social-row { display: flex; gap: 10px; }
.social-btn {
  width: 38px; height: 38px;
  border: 1.5px solid var(--social-border);
  border-radius: 50%;
  background: var(--social-bg);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer;
  font-size: .82rem; font-weight: 700;
  color: var(--text-muted);
  transition: border-color .2s, color .2s, background .4s;
}
.social-btn:hover { border-color: var(--fire); color: var(--fire); }
[data-theme="dark"] .social-btn:hover { border-color: var(--fire-bright); color: var(--fire-bright); }

/* Alert / Error */
.form-alert {
  width: 100%;
  padding: 9px 12px;
  border-radius: 10px;
  font-size: .8rem;
  font-weight: 600;
  margin-bottom: 12px;
}
.form-alert.success {
  background: rgba(21,128,61,.15);
  border: 1px solid rgba(21,128,61,.35);
  color: #16a34a;
}
[data-theme="dark"] .form-alert.success { background: rgba(21,128,61,.20); color: #4ade80; }
.form-alert.error {
  background: rgba(232,38,14,.12);
  border: 1px solid rgba(232,38,14,.30);
  color: var(--fire);
}
[data-theme="dark"] .form-alert.error { color: var(--fire-bright); }

/* ── Overlay (fire panel) ── */
.overlay {
  position: absolute;
  top: 0; bottom: 0;
  width: 50%;
  background: var(--ov-grad);
  border-radius: var(--radius);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 40px 36px;
  text-align: center;
  transition: left .7s cubic-bezier(.77,0,.175,1);
  overflow: hidden;
  z-index: 10;
}
.overlay::before {
  content: '';
  position: absolute;
  width: 280px; height: 280px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255,140,0,.35) 0%, transparent 70%);
  top: -80px; right: -80px;
  animation: flicker 5s ease-in-out infinite alternate;
}
.overlay::after {
  content: '';
  position: absolute;
  width: 200px; height: 200px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255,193,7,.25) 0%, transparent 70%);
  bottom: -50px; left: -50px;
  animation: flicker 7s ease-in-out infinite alternate-reverse;
}
@keyframes flicker {
  0%   { transform: scale(1)    translate(0,0);       opacity:.8; }
  50%  { transform: scale(1.12) translate(10px,-8px); opacity:1;  }
  100% { transform: scale(.95)  translate(-6px,12px); opacity:.7; }
}
.ember {
  position: absolute;
  border-radius: 50%;
  background: rgba(255,193,7,.22);
  border: 1.5px solid rgba(255,140,0,.4);
  animation: rise 9s ease-in-out infinite alternate;
}
.ember:nth-child(1) { width:80px; height:80px; top:10%; left:6%;    animation-delay:0s; }
.ember:nth-child(2) { width:50px; height:50px; top:60%; right:8%;   animation-delay:3s; }
.ember:nth-child(3) { width:35px; height:35px; bottom:14%; left:22%; animation-delay:5s; }
@keyframes rise {
  from { transform: translateY(0)     scale(1);    opacity:.5; }
  to   { transform: translateY(-22px) scale(1.1); opacity:.9; }
}
.fire-mark {
  position: absolute;
  top: 14px; left: 18px;
  font-size: .74rem; font-weight: 800;
  color: rgba(255,220,200,.75);
  letter-spacing: 1.5px;
  text-transform: uppercase;
  z-index: 3;
}
.overlay-inner { position: relative; z-index: 2; }
.overlay h3 {
  font-size: 1.7rem; font-weight: 800;
  color: #fff; line-height: 1.2;
  margin-bottom: 12px; letter-spacing: -.5px;
  text-shadow: 0 2px 14px rgba(0,0,0,.3);
}
.overlay p {
  font-size: .85rem;
  color: rgba(255,230,220,.85);
  margin-bottom: 26px; line-height: 1.65;
}
.btn-ghost {
  padding: 11px 30px;
  border: 2px solid rgba(255,255,255,.85);
  border-radius: 50px;
  background: transparent; color: #fff;
  font-family: 'Sora', sans-serif;
  font-size: .88rem; font-weight: 700;
  cursor: pointer; letter-spacing: .3px;
  transition: background .2s, color .2s;
}
.btn-ghost:hover { background: #fff; color: var(--fire-deep); }

/* ── States ── */
.auth-wrap.show-login    .overlay      { left: 50%; }
.auth-wrap.show-login    #panel-login  { opacity: 1; pointer-events: all; }
.auth-wrap.show-login    #panel-signup { opacity: 0; pointer-events: none; }
.auth-wrap.show-register .overlay      { left: 0; }
.auth-wrap.show-register #panel-login  { opacity: 0; pointer-events: none; }
.auth-wrap.show-register #panel-signup { opacity: 1; pointer-events: all; }

/* ── Responsive ── */
@media (max-width: 600px) {
  .auth-wrap { height: auto; }
  .forms-container { flex-direction: column; position: static; }
  .form-panel { width:100%; order:unset!important; opacity:1!important; pointer-events:all!important; padding:32px 24px; }
  .overlay { display: none; }
  .theme-toggle-wrap { top:12px; right:12px; }
}
</style>
</head>
<body>

{{-- Theme toggle --}}
<div class="theme-toggle-wrap">
  <button class="theme-toggle" id="themeToggle" aria-label="Toggle tema">
    <div class="toggle-knob" id="knob">🌙</div>
  </button>
  <span class="theme-label" id="themeLabel">GELAP</span>
</div>

<div class="auth-wrap show-login" id="authWrap">

  {{-- Fire overlay --}}
  <div class="overlay">
    <div class="ember"></div>
    <div class="ember"></div>
    <div class="ember"></div>
    <span class="fire-mark">SiDamkar</span>
    <div class="overlay-inner" id="overlayContent"></div>
  </div>

  <div class="forms-container">

    {{-- ── LOGIN PANEL ── --}}
    <div class="form-panel" id="panel-login">
      <h2>Login <span>here.</span></h2>

      {{-- Demo credentials hint --}}
      <div class="demo-info">
        <strong>SiDamkar</strong> — Login untuk user & admin dengan satu akun.
      </div>

      {{-- Flash messages --}}
      @if (session('success'))
        <div class="form-alert success">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="form-alert error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('auth.login.submit') }}" style="width:100%" id="loginForm">
        @csrf
        <input type="email" id="email" name="email"
               value="{{ old('email') }}"
               placeholder="Email" required autofocus autocomplete="email">

        <div class="input-wrap">
          <input type="password" id="login-pass" name="password"
                 placeholder="Password" required autocomplete="current-password">
          <button type="button" class="eye-btn" onclick="togglePass('login-pass',this)" tabindex="-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </button>
        </div>

        <div class="row-check">
          <label>
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            Ingat saya
          </label>
          <a href="#">Lupa password?</a>
        </div>

        <button class="btn-primary" type="submit">Masuk</button>
      </form>

      <p style="width:100%;text-align:center;margin:14px 0 0;font-size:.82rem;color:var(--text-muted)">
        <a href="{{ route('guest.dashboard') }}" style="font-weight:600;color:var(--fire);text-decoration:none">Lanjut sebagai guest?</a>
      </p>
    </div>

    {{-- ── REGISTER PANEL ── --}}
    <div class="form-panel" id="panel-signup">
      <h2>Register <span>here.</span></h2>

      @if ($errors->any())
        <div class="form-alert error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('auth.register.submit') }}" style="width:100%">
        @csrf
        <input type="text" id="name" name="name"
               value="{{ old('name') }}"
               placeholder="Nama Lengkap" required autofocus autocomplete="name">

        <input type="email" id="reg-email" name="email"
               value="{{ old('email') }}"
               placeholder="Email" required autocomplete="email">

        <div class="input-wrap">
          <input type="password" id="reg-pass" name="password"
                 placeholder="Password (min. 8 karakter)" required autocomplete="new-password">
          <button type="button" class="eye-btn" onclick="togglePass('reg-pass',this)" tabindex="-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </button>
        </div>

        <div class="input-wrap">
          <input type="password" id="reg-confirm" name="password_confirmation"
                 placeholder="Konfirmasi Password" required autocomplete="new-password">
          <button type="button" class="eye-btn" onclick="togglePass('reg-confirm',this)" tabindex="-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </button>
        </div>

        <button class="btn-primary" type="submit">Daftar Sekarang</button>
      </form>

      <span class="or-line">or use your account</span>
      <div class="social-row">
        <div class="social-btn">f</div>
        <div class="social-btn">G</div>
        <div class="social-btn">in</div>
      </div>
    </div>

  </div>{{-- /forms-container --}}
</div>{{-- /auth-wrap --}}

<script>
/* ── Eye toggle ── */
const EYE_OPEN = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>`;
const EYE_SHUT = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>`;

function togglePass(id, btn) {
  const inp  = document.getElementById(id);
  const show = inp.type === 'password';
  inp.type   = show ? 'text' : 'password';
  btn.innerHTML = show ? EYE_SHUT : EYE_OPEN;
  inp.focus();
}

/* ── Theme ── */
const html       = document.documentElement;
const themeBtn   = document.getElementById('themeToggle');
const themeLabel = document.getElementById('themeLabel');
const knob       = document.getElementById('knob');
let theme = localStorage.getItem('sidamkar-theme') || 'dark';

function applyTheme(t) {
  html.setAttribute('data-theme', t);
  themeLabel.textContent = t === 'dark' ? 'GELAP' : 'TERANG';
  knob.textContent       = t === 'dark' ? '🌙' : '☀️';
  localStorage.setItem('sidamkar-theme', t);
}
applyTheme(theme);
themeBtn.addEventListener('click', () => {
  theme = theme === 'dark' ? 'light' : 'dark';
  applyTheme(theme);
});

/* ── Slider logic ── */
const wrap    = document.getElementById('authWrap');
const content = document.getElementById('overlayContent');

const states = {
  login: {
    heading: 'SiDamkar<br>Siaga Kebakaran',
    body:    'Belum punya akun? Daftar sekarang dan ikut jaga keselamatan warga bersama kami.',
    btn:     'Register →',
    next:    'register',
  },
  register: {
    heading: 'Halo,<br>Kawan Kebakaran!',
    body:    'Sudah punya akun? Login dan lanjutkan memantau insiden kebakaran di sekitarmu.',
    btn:     '← Login',
    next:    'login',
  },
};

let current = 'login';

// Kalau URL mengandung 'registrasi', langsung buka panel register
if (window.location.pathname.includes('registrasi')) {
  current = 'register';
  wrap.classList.replace('show-login', 'show-register');
}


function render(s) {
  const d = states[s];
  content.innerHTML = `<h3>${d.heading}</h3><p>${d.body}</p><button class="btn-ghost" id="switchBtn">${d.btn}</button>`;
  document.getElementById('switchBtn').addEventListener('click', () => {
    const next = states[current].next;
    wrap.classList.remove('show-login', 'show-register');
    wrap.classList.add('show-' + next);
    current = next;
    render(current);
  });
}

render(current);
</script>

</body>
</html>