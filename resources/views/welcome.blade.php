<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>KampusKu: jadwal kuliah, tugas, dan agenda dalam satu layar</title>
<meta name="description" content="KampusKu menyatukan jadwal kuliah, tugas, dan agenda organisasi dalam satu dashboard, lengkap dengan pengingat deadline dan penanda jadwal bentrok.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
@verbatim
<style>
:root {
    color-scheme: light;
    --bg: #fff;
    --fg: #0f1319;
    --mut: #6a7280;
    --card: #fff;
    --line: #e2e5ea;
    --ink: #0f1319;
    --onink: #fff;
    --red: #e5312b;
    --blue: #2f4bff;
    --green: #12a36b;
    --amber: #f2a516;
    --violet: #8a52f0;
    box-sizing: border-box;
    padding-top: env(safe-area-inset-top, 0px);
    padding-bottom: env(safe-area-inset-bottom, 0px)
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: calc(72px + env(safe-area-inset-top, 0px))
}

* {
    box-sizing: border-box
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--fg);
    font: 400 17px/1.5 "Schibsted Grotesk", system-ui, -apple-system, "Segoe UI", sans-serif;
    overflow-x: hidden
}

a {
    color: inherit;
    text-decoration: none
}

:focus-visible {
    outline: 2px solid var(--blue);
    outline-offset: 3px;
    border-radius: 8px
}

body::before {
    content: "";
    position: fixed;
    inset: 0 0 auto;
    height: env(safe-area-inset-top, 0px);
    background: var(--bg);
    z-index: 30
}

nav {
    position: fixed;
    top: calc(14px + env(safe-area-inset-top, 0px));
    left: 50%;
    transform: translateX(-50%);
    width: min(1240px, calc(100% - 28px));
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 10px 0 22px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .78);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow: 0 0 0 1px var(--line), 0 14px 34px -18px rgba(15, 19, 25, .3);
    z-index: 20
}

.logo {
    font-weight: 600;
    font-size: 20px;
    letter-spacing: -.03em;
    display: flex;
    align-items: center;
    gap: 8px
}

.logo i {
    width: 22px;
    height: 22px;
    border-radius: 7px;
    background: var(--ink);
    display: grid;
    place-items: center
}

.logo i::after {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--onink)
}

.links {
    display: flex;
    gap: 28px;
    font-size: 15px
}

.links a:hover {
    color: var(--mut)
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 999px;
    background: var(--ink);
    color: var(--onink);
    font-weight: 500;
    font-size: 15px;
    border: 0;
    cursor: pointer
}

.btn.ghost {
    background: transparent;
    color: var(--fg);
    box-shadow: inset 0 0 0 1px var(--line)
}

.btn.sm {
    padding: 9px 18px
}

h1,
h2 {
    font-weight: 500;
    letter-spacing: -.055em;
    line-height: .95;
    margin: 0
}

h1 {
    font-size: clamp(44px, 8vw, 128px)
}

h2 {
    font-size: clamp(40px, 7vw, 104px)
}

.pin {
    height: 320vh
}

.hero {
    position: sticky;
    top: 0;
    height: 100svh;
    display: grid;
    place-items: center;
    text-align: center;
    padding: 120px 20px 80px;
    overflow: clip;
    perspective: 1500px;
    perspective-origin: 50% 44%;
    transform-style: preserve-3d
}

.hero .txt {
    position: relative;
    z-index: 2;
    max-width: 1280px
}

.hero p {
    max-width: 520px;
    margin: 28px auto 32px;
    color: var(--mut);
    font-size: 18px
}

.cta {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap
}

.fl {
    position: absolute;
    z-index: 1;
    will-change: transform
}

.fl .c {
    animation: bob 7s ease-in-out infinite;
    animation-delay: var(--dl, 0s)
}

@keyframes bob {
    50% {
        transform: translateY(-14px)
    }
}

.c {
    background: var(--card);
    border-radius: 18px;
    padding: 14px 16px;
    min-width: 188px;
    box-shadow: 0 18px 40px -18px rgba(15, 19, 25, .28), 0 0 0 1px var(--line);
    text-align: left;
    font-size: 14px;
    line-height: 1.35
}

.c b {
    display: block;
    font-weight: 600;
    font-size: 15px;
    letter-spacing: -.01em
}

.c small {
    color: var(--mut);
    font-size: 13px
}

.bar {
    display: block;
    width: 34px;
    height: 5px;
    border-radius: 5px;
    margin-bottom: 10px;
    background: var(--k, var(--blue))
}

.chip {
    display: inline-block;
    margin-top: 8px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: #fff;
    background: var(--k, var(--red))
}

.c.solid {
    background: var(--k);
    color: #fff;
    box-shadow: none
}

.c.solid small {
    color: rgba(255, 255, 255, .8)
}

section {
    padding: clamp(80px, 12vw, 180px) clamp(20px, 5vw, 64px)
}

.wrap {
    max-width: 1280px;
    margin: 0 auto
}

.feat {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: clamp(24px, 5vw, 80px);
    align-items: center
}

.feat p.lead {
    color: var(--mut);
    max-width: 380px;
    margin: 24px 0 0
}

.list {
    position: relative;
    margin-top: 24px;
    display: grid
}

.feat h2 {
    font-size: clamp(36px, 5vw, 76px)
}

.list a {
    cursor: pointer;
    font-size: clamp(30px, 4.2vw, 60px);
    font-weight: 500;
    letter-spacing: -.05em;
    line-height: 1.05;
    color: var(--line);
    transition: color .25s;
    display: block;
    padding: 2px 0 2px 1.15em
}

.list a:hover {
    color: var(--mut)
}

.list a[aria-selected="true"] {
    color: var(--fg)
}

.arr {
    position: absolute;
    left: 0;
    top: 0;
    font-size: clamp(30px, 4.2vw, 60px);
    font-weight: 500;
    letter-spacing: -.05em;
    line-height: 1.05;
    padding: 2px 0;
    transition: transform .12s linear;
    pointer-events: none
}

.go {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 10px 18px;
    border-radius: 999px;
    background: var(--ink);
    color: #fff;
    font-size: 15px;
    font-weight: 500;
    z-index: 2
}

.fsec {
    padding: 0
}

.fpin {
    height: 380vh
}

.fstick {
    position: sticky;
    top: 0;
    height: 100svh;
    display: flex;
    align-items: center;
    padding: 96px clamp(20px, 5vw, 64px) 24px
}

.fstick .wrap {
    width: 100%
}

.stage {
    position: relative;
    aspect-ratio: 4/5;
    max-height: min(560px, 64vh);
    border-radius: 28px;
    background: var(--card);
    box-shadow: inset 0 0 0 1px var(--line);
    display: grid;
    place-items: center;
    overflow: hidden
}

.stage .c {
    min-width: 240px;
    font-size: 16px;
    padding: 20px;
    animation: pop .5s cubic-bezier(.2, .9, .3, 1.2)
}

.stage .c b {
    font-size: 22px;
    letter-spacing: -.03em;
    margin-bottom: 4px
}

@keyframes pop {
    from {
        opacity: 0;
        transform: scale(.9) rotate(-3deg)
    }
}

.cap {
    position: absolute;
    left: 24px;
    right: 24px;
    bottom: 22px;
    color: var(--mut);
    font-size: 15px
}

.dark {
    background: #f3f4f6
}

.dark .mut {
    color: var(--mut)
}

.cf {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(24px, 6vw, 96px);
    align-items: center
}

.day {
    position: relative;
    height: 300px;
    margin-top: 12px;
    background: repeating-linear-gradient(#0000 0 59px, var(--line) 59px 60px) #fff;
    box-shadow: 0 0 0 1px var(--line);
    border-radius: 18px;
    padding: 0 0 0 54px
}

.day span.h {
    position: absolute;
    left: 0;
    font-size: 13px;
    opacity: .55;
    transform: translateY(-9px)
}

.blk {
    position: absolute;
    border-radius: 14px;
    padding: 10px 14px;
    font-size: 14px;
    color: #fff;
    line-height: 1.3
}

.blk b {
    display: block;
    font-weight: 600
}

.a {
    left: 54px;
    width: calc(52% - 54px);
    top: 0;
    height: 120px;
    background: var(--blue)
}

.b {
    left: 46%;
    right: 0;
    top: 60px;
    height: 120px;
    background: var(--violet);
    cursor: grab;
    touch-action: none;
    user-select: none;
    transition: top .12s
}

.b:active {
    cursor: grabbing
}

@keyframes shake {

    0%,
    86%,
    100% {
        transform: none
    }

    90% {
        transform: translateX(-5px)
    }

    94% {
        transform: translateX(5px)
    }
}

.zone {
    position: absolute;
    left: 46%;
    width: calc(6% + 0px);
    right: auto;
    top: 60px;
    height: 60px;
    background: repeating-linear-gradient(135deg, var(--red) 0 6px, #0000 6px 12px);
    z-index: 2;
    border-radius: 6px
}

.alert {
    margin-top: 18px;
    display: inline-flex;
    gap: 10px;
    align-items: center;
    padding: 10px 16px;
    border-radius: 14px;
    background: var(--red);
    color: #fff;
    font-weight: 600;
    font-size: 15px
}

.alert {
    transition: background .25s
}

.alert.ok {
    background: var(--green)
}

.zone {
    pointer-events: none
}

.hint {
    margin-top: 22px;
    font-size: 14px;
    color: var(--mut)
}

.fl .c {
    cursor: grab;
    touch-action: none;
    user-select: none
}

.fl .c {
    transition: scale .2s, box-shadow .2s
}

.fl.drag .c {
    cursor: grabbing;
    animation-play-state: paused;
    scale: 1.07;
    box-shadow: 0 30px 60px -20px rgba(15, 19, 25, .4), 0 0 0 1px var(--line)
}

.btn {
    transition: transform .15s
}

.btn {
    transform: translate(var(--tx, 0px), var(--ty, 0px))
}

.btn:hover {
    transform: translate(var(--tx, 0px), calc(var(--ty, 0px) - 2px))
}

.btn:active {
    transform: scale(.96)
}

.stage .c {
    will-change: transform
}

.w {
    display: inline-block;
    overflow: hidden;
    vertical-align: top;
    padding: .06em .05em .12em;
    margin: -.06em -.05em -.12em
}

.w>span {
    display: inline-block;
    transform: translateY(110%);
    transition: transform .9s cubic-bezier(.2, .8, .2, 1) calc(var(--i)*70ms)
}

.in .w>span {
    transform: none
}

@keyframes up {
    from {
        opacity: 0;
        transform: translateY(16px)
    }
}

@keyframes fin {
    from {
        opacity: 0
    }
}

.hero .txt p,
.hero .txt .cta {
    animation: up .9s .55s cubic-bezier(.2, .8, .2, 1) backwards
}

.fl {
    animation: fin .9s cubic-bezier(.2, .8, .2, 1) backwards;
    animation-delay: calc(var(--n, 0)*55ms)
}

.progbar {
    position: fixed;
    top: 0;
    left: 0;
    height: 3px;
    width: 100%;
    transform-origin: 0 50%;
    transform: scaleX(0);
    background: var(--ink);
    z-index: 40
}

.links a {
    position: relative
}

.links a::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: -6px;
    height: 2px;
    background: var(--fg);
    transform: scaleX(0);
    transition: transform .3s
}

.links a.on::after {
    transform: scaleX(1)
}

.stage::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 40%), rgba(47, 75, 255, .1), transparent 60%);
    opacity: 0;
    transition: opacity .3s;
    pointer-events: none
}

.stage:hover::after {
    opacity: 1
}

.b.shake {
    animation: shake .5s
}

.c.p {
    width: 132px;
    min-width: 0;
    height: 176px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: var(--k);
    color: #fff;
    border-radius: 14px
}

.c.p b {
    font-size: 24px;
    letter-spacing: -.045em;
    line-height: 1
}

.c.p small {
    color: rgba(255, 255, 255, .8)
}

.c.p.l {
    background: #fff;
    color: var(--k)
}

.c.p.l small {
    color: var(--mut)
}

.hero.ring .fl .c {
    animation: none
}

.ringcap {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 7%;
    padding: 0 20px;
    text-align: center;
    z-index: 4;
    opacity: 0;
    pointer-events: none;
    font-size: clamp(26px, 3.6vw, 52px);
    font-weight: 500;
    letter-spacing: -.05em;
    line-height: 1
}

.ringcap span {
    display: block;
    margin-top: 14px;
    font-size: 16px;
    letter-spacing: 0;
    color: var(--mut);
    font-weight: 400
}

.steps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-top: 64px
}

.steps div {
    border-top: 1px solid var(--line);
    padding-top: 18px;
    transition: transform .3s, border-color .3s
}

.steps div:hover {
    transform: translateY(-6px);
    border-color: var(--fg)
}

.steps b {
    display: block;
    font-size: 22px;
    letter-spacing: -.03em;
    margin: 6px 0 8px;
    font-weight: 600
}

.steps span {
    color: var(--mut);
    font-size: 14px
}

.steps p {
    margin: 0;
    color: var(--mut);
    font-size: 15px
}

.mq {
    overflow: hidden;
    padding: 20px 0 0;
    mask-image: linear-gradient(90deg, #0000, #000 8%, #000 92%, #0000)
}

.mq .row {
    display: flex;
    gap: 16px;
    width: max-content;
    animation: run 38s linear infinite
}

.mq .row.r {
    animation-direction: reverse;
    margin-top: 16px;
    animation-duration: 46s
}

.mq:hover .row {
    animation-play-state: paused
}

@keyframes run {
    to {
        transform: translateX(-50%)
    }
}

.mq .c {
    min-width: 220px
}

.end {
    text-align: center;
    padding-bottom: 120px
}

.end p {
    color: var(--mut);
    margin: 24px 0 32px
}

footer {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 22px clamp(20px, 5vw, 64px) 28px;
    font-size: 14px;
    color: var(--mut);
    border-top: 1px solid var(--line)
}

@media (max-width:860px) {
    .links {
        display: none
    }

    .feat,
    .cf {
        grid-template-columns: 1fr
    }

    .steps {
        grid-template-columns: 1fr 1fr
    }

    .fl.hm {
        display: none
    }

    .stage {
        aspect-ratio: 1;
        max-height: none
    }

    .fpin {
        height: auto
    }

    .fstick {
        position: static;
        height: auto;
        padding: 90px 20px 40px
    }
}

@media (prefers-reduced-motion:reduce) {

    .fl,
    .fl .c,
    .mq .row,
    .b,
    .hero .txt p,
    .hero .txt .cta {
        animation: none
    }

    html {
        scroll-behavior: auto
    }
}
</style>
@endverbatim
</head>
<body>
<div class="progbar" id="progbar"></div>
<nav>
  <a class="logo" href="#atas"><i></i>KampusKu</a>
  <div class="links"><a href="#fitur">Fitur</a><a href="#bentrok">Bentrok</a><a href="#cara">Cara kerja</a></div>
  <div style="display:flex;gap:8px;align-items:center">
    @auth
      <a class="btn sm" href="{{ route('dashboard') }}">Buka dashboard</a>
    @else
      <a href="{{ route('login') }}" style="font-size:15px;padding:0 10px">Masuk</a><a class="btn sm" href="{{ route('register') }}">Daftar</a>
    @endauth
  </div>
</nav>

<div class="pin"><header class="hero" id="atas">
  <div class="fl" data-d="0.5" data-r="-6" style="left:5%;top:20%"><div class="c" style="--k:var(--blue)"><span class="bar"></span><b>Metode Penelitian</b><small>12.00 sampai 15.00, R.G0301</small></div></div>
  <div class="fl" data-d="1.1" data-r="5" style="left:18%;top:62%"><div class="c solid" style="--k:var(--amber);--dl:-2s"><b>Laporan Final PWBF</b><small>Deadline besok, 23.59</small><span class="chip" style="background:#0f1319">H-1</span></div></div>
  <div class="fl hm" data-d="0.8" data-r="-3" style="left:3%;top:48%"><div class="c" style="--dl:-4s"><span class="bar" style="--k:var(--green)"></span><b>Animasi Komputer</b><small>10.00 sampai 11.40, Lab 1</small></div></div>
  <div class="fl" data-d="0.6" data-r="7" style="right:6%;top:18%"><div class="c" style="--dl:-1s"><span class="bar" style="--k:var(--violet)"></span><b>Rapat Musker</b><small>09.00 sampai 22.00, Jsem1</small></div></div>
  <div class="fl" data-d="1.3" data-r="-5" style="right:16%;top:64%"><div class="c" style="--dl:-3s"><b style="color:var(--red)">Bentrok</b><small>Basis Data bertabrakan dengan Rapat BEM</small></div></div>
  <div class="fl hm" data-d="0.9" data-r="4" style="right:2%;top:46%"><div class="c solid" style="--k:var(--ink);--dl:-5s"><b style="color:var(--onink)">Pengingat H-3</b><small style="color:color-mix(in srgb,var(--onink) 70%,transparent)">Kuis Statistika hari Kamis</small></div></div>
  <div class="txt">
    <h1>Jadwalmu sudah ada. Sekarang tertata.</h1>
    <p>KampusKu menyatukan jadwal kuliah, tugas, dan agenda organisasi dalam satu dashboard. Pengingat deadline dan penanda jadwal bentrok sudah ada di dalamnya.</p>
    <div class="cta">
      @auth
        <a class="btn" href="{{ route('dashboard') }}">Buka dashboard</a>
      @else
        <a class="btn" href="{{ route('register') }}">Mulai sekarang</a>
      @endauth
      <a class="btn ghost" href="#fitur">Lihat fitur</a>
    </div>
  </div>
<div class="ringcap" id="ringcap">Kuliah, tugas, dan agenda berputar di satu tempat.<span>Terus scroll untuk memutar kartunya.</span></div>
</header></div>

<section id="fitur" class="fsec"><div class="fpin"><div class="fstick">
  <div class="wrap feat">
    <div>
      <h2>Mulai dari yang penting.</h2>
      <p class="lead">Pilih satu bagian untuk melihat bentuknya. Semua data hanya terlihat oleh akunmu.</p>
      <div class="list" id="list"></div>
    </div>
    <div class="stage" id="stage" aria-live="polite"></div>
  </div>
</div></div></div>
</section>

<section class="dark" id="bentrok">
  <div class="wrap cf">
    <div>
      <h2>Bentrok? Langsung ketahuan.</h2>
      <p class="mut" style="max-width:420px;margin:24px 0 0">Kuliah dan agenda yang jamnya tumpang tindih ditandai merah, lengkap dengan nama kegiatan yang bertabrakan. Kegiatan yang berurutan, misalnya selesai 10.00 lalu mulai 10.00, tidak dihitung bentrok.</p>
      <div class="alert" id="alertBox"><span id="alertTxt">Basis Data × Rapat BEM, 09.00 sampai 10.00</span></div>
      <p class="mut" style="margin:14px 0 0;font-size:15px">Coba sendiri: seret kartu Rapat BEM ke atas atau ke bawah.</p>
    </div>
    <div class="day" aria-label="Contoh jadwal hari Senin dengan dua kegiatan bentrok">
      <span class="h" style="top:0">08.00</span><span class="h" style="top:60px">09.00</span><span class="h" style="top:120px">10.00</span><span class="h" style="top:180px">11.00</span><span class="h" style="top:240px">12.00</span>
      <div class="blk a"><b>Basis Data</b>08.00 sampai 10.00</div>
      <div class="blk b" id="bBlk" tabindex="0" role="slider" aria-label="Waktu mulai Rapat BEM" aria-valuemin="0" aria-valuemax="180"><b>Rapat BEM</b><span id="bTime">09.00 sampai 11.00</span></div>
      <div class="zone" id="zone"></div>
    </div>
  </div>
</section>

<section id="cara">
  <div class="wrap">
    <h2>Empat langkah, lalu semuanya jalan.</h2>
    <div class="steps">
      <div><span>1</span><b>Tambah mata kuliah</b><p>Kode, nama, SKS, dosen, dan warna.</p></div>
      <div><span>2</span><b>Atur jadwal mingguan</b><p>Hari, jam mulai, jam selesai, ruangan.</p></div>
      <div><span>3</span><b>Catat tugas dan agenda</b><p>Deadline, prioritas, dan kegiatan organisasi.</p></div>
      <div><span>4</span><b>Buka dashboard</b><p>7 hari ke depan, tugas terdekat, dan bentrok.</p></div>
    </div>
  </div>
  <div class="mq" aria-hidden="true">
    <div class="row" id="r1"></div><div class="row r" id="r2"></div>
  </div>
</section>

<section class="end" id="mulai">
  <h2>Taruh semuanya di sini. Lihat mana yang bentrok.</h2>
  <p>Daftar dengan email, lalu isi mata kuliah dan jadwal pertamamu.</p>
  <div class="cta">
    @auth
      <a class="btn" href="{{ route('dashboard') }}">Buka dashboard</a>
    @else
      <a class="btn" href="{{ route('register') }}">Buat akun</a>
      <a class="btn ghost" href="{{ route('login') }}">Saya sudah punya akun</a>
    @endauth
  </div>
</section>
<footer><span>© 2026 KampusKu</span><span>Proyek akhir PWBF, dibuat dengan Laravel 13</span></footer>

<script>window.FITUR=s=>"{{ url('/fitur') }}/"+s;</script>
@verbatim
<script>
const FITUR = window.FITUR || (s => '#' + s);
const F = [{
        t: "Jadwal",
        d: "Jadwal kuliah mingguan per hari, jam, dan ruangan.",
        h: '<span class="bar" style="--k:var(--blue)"></span><b>Basis Data</b><small>Senin, 08.00 sampai 09.40<br>R. 3.2, 3 SKS</small>'
    },
    {
        t: "Tugas",
        d: "Deadline, prioritas, status, dan pencarian.",
        h: '<span class="bar" style="--k:var(--amber)"></span><b>Laporan Final PWBF</b><small>Prioritas tinggi, belum selesai<br>Estimasi 6 jam</small><br><span class="chip" style="--k:var(--amber)">Deadline besok</span>'
    },
    {
        t: "Pengingat",
        d: "Muncul otomatis H-3, H-1, dan hari H.",
        h: '<span class="bar" style="--k:var(--ink)"></span><b>Pengingat H-1</b><small>Laporan Final PWBF jatuh tempo besok pukul 23.59</small>'
    },
    {
        t: "Agenda",
        d: "Kegiatan organisasi lengkap dengan tanggal dan lokasi.",
        h: '<span class="bar" style="--k:var(--violet)"></span><b>Rapat BEM</b><small>Rabu, 09.00 sampai 11.00<br>Aula Utama</small>'
    },
    {
        t: "Bentrok",
        d: "Jam tumpang tindih ditandai merah.",
        h: '<span class="bar" style="--k:var(--red)"></span><b style="color:var(--red)">Jadwal bentrok</b><small>Basis Data bertabrakan dengan Rapat BEM</small>'
    },
    {
        t: "Dashboard",
        d: "Semuanya ringkas untuk 7 hari ke depan.",
        h: '<span class="bar" style="--k:var(--green)"></span><b>7 hari ke depan</b><small>12 kegiatan, 3 tugas mendekati deadline<br>1 jadwal bentrok</small>'
    }
];
const list = document.getElementById('list'),
    stage = document.getElementById('stage');
let cur = 0,
    timer;
F.forEach((f, i) => {
    const a = document.createElement('a');
    a.textContent = f.t;
    a.href = FITUR(f.t.toLowerCase());
    a.onmouseenter = () => {
        if (matchMedia('(max-width:860px)').matches) pick(i)
    };
    list.appendChild(a)
});

function pick(i) {
    cur = i;
    [...list.children].forEach((b, j) => b.setAttribute('aria-selected', j === i));
    const f = F[i];
    stage.innerHTML = '<a class="go" href="' + FITUR(f.t.toLowerCase()) + '">Buka halaman ' + f.t + '</a><div class="c">' + f.h + '</div><div class="cap">' + f.d + '</div>'
}
pick(0);
const arr = document.createElement('div');
arr.className = 'arr';
arr.textContent = '→';
arr.setAttribute('aria-hidden', 'true');
list.appendChild(arr);
const fs = document.querySelector('.fpin'),
    yc = k => list.children[k].offsetTop + list.children[k].offsetHeight / 2;

function fsync() {
    let pos = 0;
    if (!matchMedia('(max-width:860px)').matches) {
        const r = fs.getBoundingClientRect();
        pos = Math.max(0, Math.min(1, -r.top / (fs.offsetHeight - innerHeight))) * (F.length - 1)
    } else {
        let best = 1e9;
        for (let i = 0; i < F.length; i++) {
            const b = list.children[i].getBoundingClientRect(),
                dd = Math.abs(b.top + b.height / 2 - innerHeight / 2);
            if (dd < best) {
                best = dd;
                pos = i
            }
        }
    }
    const i = Math.round(pos);
    if (i !== cur) pick(i);
    const lo = Math.floor(pos),
        hi = Math.min(F.length - 1, lo + 1);
    arr.style.transform = 'translateY(' + (yc(lo) + (yc(hi) - yc(lo)) * (pos - lo) - arr.offsetHeight / 2) + 'px)'
}
addEventListener('scroll', fsync, {
    passive: true
});
addEventListener('resize', fsync);
if (document.fonts) document.fonts.ready.then(fsync);
fsync();
stage.addEventListener('pointermove', e => {
    const c = stage.querySelector('.c');
    if (!c) return;
    const r = stage.getBoundingClientRect();
    c.style.transform = 'perspective(700px) rotateY(' + (((e.clientX - r.left) / r.width - .5) * 24) + 'deg) rotateX(' + (-((e.clientY - r.top) / r.height - .5) * 24) + 'deg)'
});
stage.addEventListener('pointerleave', () => {
    const c = stage.querySelector('.c');
    if (c) c.style.transform = ''
});
const cards = [
    ['Basis Data', 'Senin 08.00', '--blue'],
    ['Laporan PWBF', 'H-1', '--amber'],
    ['Rapat BEM', 'Rabu 09.00', '--violet'],
    ['Pemrograman Web', 'Selasa 10.00', '--green'],
    ['Kuis Statistika', 'H-3', '--red'],
    ['Makalah Etika', 'Selesai', '--ink']
];
['r1', 'r2'].forEach((id, n) => {
    const el = document.getElementById(id);
    const set = (n ? [...cards].reverse() : cards);
    el.innerHTML = [...set, ...set, ...set, ...set].map(c => '<div class="c"><span class="bar" style="--k:var(' + c[2] + ')"></span><b>' + c[0] + '</b><small>' + c[1] + '</small></div>').join('')
});
const hero = document.querySelector('.hero');
[
    [30, 5, .35, -8, .7, 2.5, .55, 'p', 'Statistika', 'Kamis 13.00', '--red'],
    [47, 1, .5, 6, .8, 1.5, .7, 'p', 'PWBF', 'Selasa', '--ink'],
    [63, 7, .4, -5, .65, 2.5, .5, 't', 'Kuis H-3', 'Statistika', '--amber'],
    [78, 2, .6, 9, .85, 1, .85, 'p', 'Agenda', 'Sabtu', '--green'],
    [14, 34, .45, 8, .7, 2, .6, 't', 'Praktikum', 'Lab 2, 14.00', '--green'],
    [40, 24, .3, 5, .6, 3, .4, 'p', 'Tugas', 'H-1', '--amber'],
    [58, 26, .3, -4, .6, 3, .4, 't', 'Rapat', 'Aula', '--violet'],
    [76, 36, .55, -9, .75, 2, .65, 'p', 'Jadwal', '7 hari', '--blue'],
    [34, 52, .25, -3, .55, 3.5, .3, 'p', 'KampusKu', '', '--ink'],
    [56, 54, .25, 6, .55, 3.5, .3, 't', 'H-0', 'Hari ini', '--red'],
    [32, 68, .4, -6, .7, 2, .5, 't', 'Makalah', 'Jumat 16.00', '--red'],
    [3, 80, .8, -7, .95, 0, 1, 'p', 'Kuliah', 'Senin', '--blue'],
    [26, 90, .5, -6, .8, 1.5, .75, 'p', 'Kelompok', 'PWBF', '--violet'],
    [44, 92, .35, 9, .65, 2.5, .5, 't', 'Etika Profesi', 'Selesai', '--green'],
    [62, 90, .45, -7, .8, 2, .65, 'p', 'Lab 1', '10.00', '--green'],
    [80, 80, 1, 4, 1.05, 0, 1, 'p', 'Deadline', 'Besok', '--red'],
    [92, 88, .4, 8, .7, 2.5, .55, 'p', 'Dashboard', 'Hari ini', '--ink']
].forEach((a, i) => {
    const e = document.createElement('div');
    e.className = 'fl' + (i % 2 ? ' hm' : '');
    e.dataset.d = a[2];
    e.dataset.r = a[3];
    e.dataset.s = a[4];
    e.dataset.b = a[5];
    e.dataset.o = a[6];
    e.style.cssText = 'left:' + a[0] + '%;top:' + a[1] + '%;scale:' + a[4] + ';filter:blur(' + a[5] + 'px);opacity:' + a[6];
    e.innerHTML = '<div class="c' + (a[7] == 'p' ? ' p' + (i % 3 == 0 ? ' l' : '') : '') + '" style="--k:var(' + a[10] + ');--dl:-' + ((i * 1.7) % 7).toFixed(1) + 's">' + (a[7] == 'p' ? '<small>' + a[9] + '</small><b>' + a[8] + '</b>' : '<span class="bar"></span><b>' + a[8] + '</b><small>' + a[9] + '</small>') + '</div>';
    hero.appendChild(e)
});
const fl = [...document.querySelectorAll('.fl')];
let mx = 0,
    my = 0,
    sy = 0,
    q = 0,
    RE = 0,
    act = [];
const pin = document.querySelector('.pin'),
    txt = document.querySelector('.hero .txt'),
    rc = document.getElementById('ringcap'),
    reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

function measure() {
    fl.forEach(e => {
        const c = e.firstElementChild;
        if (e._l0 === undefined) {
            e._l0 = e.style.left;
            e._r0 = e.style.right;
            e._s = +e.dataset.s || 1;
            e._b = +e.dataset.b || 0;
            e._o = +e.dataset.o || 1
        }
        e.style.left = e._l0;
        e.style.right = e._r0;
        c.style.width = c.style.height = ''
    });
    act = fl.filter(e => e.offsetParent);
    act.forEach((e, i) => {
        const c = e.firstElementChild;
        e._w = c.offsetWidth;
        e._h = c.offsetHeight;
        e._L = e.offsetLeft;
        e._T = e.offsetTop;
        e._i = i;
        e.style.left = e._L + 'px';
        e.style.right = 'auto'
    })
}

function draw() {
    q = 0;
    const pr = pin.getBoundingClientRect(),
        p = reduce ? 0 : Math.max(0, Math.min(1, -pr.top / (pin.offsetHeight - innerHeight)));
    const k = Math.min(1, p / .42),
        E = k * k * (3 - 2 * k);
    RE = E;
    const L = (a, b, t) => a + (b - a) * t,
        cx = hero.clientWidth / 2,
        cy = hero.clientHeight / 2 - 20,
        R = Math.min(innerWidth * .34, 340),
        spin = p * 520 + mx * 60 * E,
        N = act.length,
        cp = Math.min(sy, innerHeight * .6);
    hero.classList.toggle('ring', E > .05);
    act.forEach(e => {
        const d = +e.dataset.d,
            r = +e.dataset.r,
            c = e.firstElementChild,
            w = L(e._w, 132, E),
            h = L(e._h, 176, E);
        if (E > 0) {
            c.style.width = w + 'px';
            c.style.height = h + 'px'
        } else {
            c.style.width = c.style.height = ''
        }
        const tx = L(mx * d * 36 + (e._x || 0), cx - (e._L + w / 2), E),
            ty = L(my * d * 36 - cp * d * .3 + (e._y || 0), cy - (e._T + h / 2), E),
            th = (e._i * 360 / N + spin) * E;
        e.style.transform = 'translate3d(' + tx + 'px,' + ty + 'px,0) rotateY(' + th + 'deg) translateZ(' + (R * E) + 'px) rotate(' + ((r + cp * d * .012) * (1 - E)) + 'deg)';
        e.style.scale = L(e._s, 1, E);
        e.style.filter = 'blur(' + L(e._b, 0, E) + 'px)';
        e.style.opacity = L(e._o, 1, E);
        e.style.pointerEvents = E > .15 ? 'none' : ''
    });
    const f = Math.max(0, 1 - p / .22);
    txt.style.opacity = f;
    txt.style.transform = 'translateY(' + (-p * 160) + 'px)';
    txt.style.pointerEvents = f < .1 ? 'none' : '';
    rc.style.opacity = Math.max(0, Math.min(1, (p - .55) / .2))
}

function ask() {
    if (!q) {
        q = 1;
        requestAnimationFrame(draw)
    }
}
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    addEventListener('scroll', () => {
        sy = Math.min(scrollY, innerHeight * 1.2);
        ask()
    }, {
        passive: true
    });
    addEventListener('pointermove', e => {
        mx = e.clientX / innerWidth - .5;
        my = e.clientY / innerHeight - .5;
        ask()
    })
}
measure();
addEventListener('resize', () => {
    measure();
    ask()
});
if (document.fonts) document.fonts.ready.then(() => {
    measure();
    ask()
});
draw();
fl.forEach(e => {
    const c = e.firstElementChild;
    let sx, sy0, bx, by, vx = 0,
        vy = 0,
        lx, ly, raf;
    const glide = () => {
        vx *= .9;
        vy *= .9;
        e._x = (e._x || 0) + vx;
        e._y = (e._y || 0) + vy;
        ask();
        if (Math.hypot(vx, vy) > .3 && !e.classList.contains('drag') && RE < .15) raf = requestAnimationFrame(glide)
    };
    c.addEventListener('pointerdown', v => {
        if (RE > .15) return;
        cancelAnimationFrame(raf);
        c.setPointerCapture(v.pointerId);
        sx = lx = v.clientX;
        sy0 = ly = v.clientY;
        bx = e._x || 0;
        by = e._y || 0;
        vx = vy = 0;
        e.classList.add('drag');
        e.style.zIndex = 3
    });
    c.addEventListener('pointermove', v => {
        if (e.classList.contains('drag')) {
            e._x = bx + v.clientX - sx;
            e._y = by + v.clientY - sy0;
            vx = v.clientX - lx;
            vy = v.clientY - ly;
            lx = v.clientX;
            ly = v.clientY;
            ask()
        }
    });
    ['pointerup', 'pointercancel'].forEach(n => c.addEventListener(n, () => {
        if (!e.classList.contains('drag')) return;
        e.classList.remove('drag');
        glide()
    }))
});
const tm = m => {
    m += 480;
    return String(m / 60 | 0).padStart(2, '0') + '.' + String(m % 60).padStart(2, '0')
};
const Bk = document.getElementById('bBlk'),
    Zn = document.getElementById('zone'),
    AB = document.getElementById('alertBox'),
    AT = document.getElementById('alertTxt'),
    BT = document.getElementById('bTime');

function setB(t) {
    Bk.style.top = t + 'px';
    BT.textContent = tm(t) + ' sampai ' + tm(t + 120);
    Bk.setAttribute('aria-valuenow', t);
    if (t < 120) {
        if (!window._cf) {
            Bk.classList.remove('shake');
            void Bk.offsetWidth;
            Bk.classList.add('shake')
        }
        window._cf = 1;
        Zn.style.display = 'block';
        Zn.style.top = t + 'px';
        Zn.style.height = (120 - t) + 'px';
        AB.classList.remove('ok');
        AT.textContent = 'Basis Data × Rapat BEM, ' + tm(t) + ' sampai 10.00'
    } else {
        window._cf = 0;
        Zn.style.display = 'none';
        AB.classList.add('ok');
        AT.textContent = t == 120 ? 'Berurutan, tidak dihitung bentrok' : 'Tidak bentrok'
    }
}
let dt = 60,
    y0, t0, dg = 0;
const cl = v => Math.max(0, Math.min(180, v));
Bk.addEventListener('pointerdown', e => {
    Bk.setPointerCapture(e.pointerId);
    dg = 1;
    y0 = e.clientY;
    t0 = dt
});
Bk.addEventListener('pointermove', e => {
    if (dg) {
        dt = cl(Math.round((t0 + e.clientY - y0) / 30) * 30);
        setB(dt)
    }
});
['pointerup', 'pointercancel'].forEach(n => Bk.addEventListener(n, () => dg = 0));
Bk.addEventListener('keydown', e => {
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        dt = cl(dt + (e.key === 'ArrowDown' ? 30 : -30));
        setB(dt)
    }
});
fl.forEach((e, i) => e.style.setProperty('--n', i));
document.querySelectorAll('.btn').forEach(b => {
    b.addEventListener('pointermove', e => {
        const r = b.getBoundingClientRect();
        b.style.setProperty('--tx', (e.clientX - r.left - r.width / 2) * .22 + 'px');
        b.style.setProperty('--ty', (e.clientY - r.top - r.height / 2) * .3 + 'px')
    });
    b.addEventListener('pointerleave', () => {
        b.style.setProperty('--tx', '0px');
        b.style.setProperty('--ty', '0px')
    })
});
const pb = document.getElementById('progbar');
addEventListener('scroll', () => {
    pb.style.transform = 'scaleX(' + (scrollY / (document.documentElement.scrollHeight - innerHeight || 1)) + ')'
}, {
    passive: true
});
const lk = [...document.querySelectorAll('.links a')];
const spy = new IntersectionObserver(es => es.forEach(x => lk.forEach(a => {
    if (a.getAttribute('href') === '#' + x.target.id) a.classList.toggle('on', x.isIntersecting)
})), {
    rootMargin: '-45% 0px -50% 0px'
});
['fitur', 'bentrok', 'cara'].forEach(id => spy.observe(document.getElementById(id)));
stage.addEventListener('pointermove', e => {
    const r = stage.getBoundingClientRect();
    stage.style.setProperty('--mx', (e.clientX - r.left) + 'px');
    stage.style.setProperty('--my', (e.clientY - r.top) + 'px')
});
if (!reduce) {
    const split = el => {
        const t = el.textContent.trim();
        let n = 0;
        el.setAttribute('aria-label', t);
        el.innerHTML = t.split(/\s+/).map(w => '<span class="w" aria-hidden="true"><span style="--i:' + (n++) + '">' + w + '</span></span>').join(' ')
    };
    const hs = [...document.querySelectorAll('h1,h2')];
    hs.forEach(split);
    const io = new IntersectionObserver(es => es.forEach(x => {
        if (x.isIntersecting) {
            x.target.classList.add('in');
            io.unobserve(x.target)
        }
    }), {
        threshold: .35
    });
    hs.forEach(h => h.tagName == 'H1' ? requestAnimationFrame(() => requestAnimationFrame(() => h.classList.add('in'))) : io.observe(h));
    const rows = [...document.querySelectorAll('.mq .row')];
    let lv = scrollY;
    (function vel() {
        const v = Math.abs(scrollY - lv);
        lv = scrollY;
        const t = 1 + Math.min(v * .3, 7);
        rows.forEach(r => r.getAnimations().forEach(a => {
            a.playbackRate += (t - a.playbackRate) * .12
        }));
        requestAnimationFrame(vel)
    })()
}
setB(60);
</script>
@endverbatim
</body>
</html>
