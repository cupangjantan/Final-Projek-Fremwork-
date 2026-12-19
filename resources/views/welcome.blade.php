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
:root{--bg:#f6f7f9;--fg:#0f1319;--mut:#6a7280;--card:#fff;--line:#e2e5ea;--ink:#0f1319;--onink:#fff;--red:#e5312b;--blue:#2f4bff;--green:#12a36b;--amber:#f2a516;--violet:#8a52f0;
box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#0d0f13;--fg:#f2f4f7;--mut:#8b93a1;--card:#171a21;--line:#262a33;--ink:#f2f4f7;--onink:#0d0f13}}
:root[data-theme="dark"]{--bg:#0d0f13;--fg:#f2f4f7;--mut:#8b93a1;--card:#171a21;--line:#262a33;--ink:#f2f4f7;--onink:#0d0f13}
html{scroll-behavior:smooth;scroll-padding-top:calc(72px + env(safe-area-inset-top,0px))}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--fg);font:400 17px/1.5 "Schibsted Grotesk",system-ui,-apple-system,"Segoe UI",sans-serif;overflow-x:hidden}
a{color:inherit;text-decoration:none}
:focus-visible{outline:2px solid var(--blue);outline-offset:3px;border-radius:8px}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--bg);z-index:30}
nav{position:fixed;top:env(safe-area-inset-top,0px);left:0;right:0;height:64px;display:flex;align-items:center;justify-content:space-between;padding:0 clamp(16px,4vw,40px);background:color-mix(in srgb,var(--bg) 82%,transparent);backdrop-filter:blur(12px);z-index:20}
.logo{font-weight:600;font-size:20px;letter-spacing:-.03em;display:flex;align-items:center;gap:8px}
.logo i{width:22px;height:22px;border-radius:7px;background:var(--ink);display:grid;place-items:center}
.logo i::after{content:"";width:8px;height:8px;border-radius:50%;background:var(--onink)}
.links{display:flex;gap:28px;font-size:15px}.links a:hover{color:var(--mut)}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;background:var(--ink);color:var(--onink);font-weight:500;font-size:15px;border:0;cursor:pointer}
.btn.ghost{background:transparent;color:var(--fg);box-shadow:inset 0 0 0 1px var(--line)}
.btn.sm{padding:9px 18px}
h1,h2{font-weight:500;letter-spacing:-.055em;line-height:.95;margin:0}
h1{font-size:clamp(48px,10.5vw,168px)}
h2{font-size:clamp(40px,7vw,104px)}
.hero{position:relative;min-height:100svh;display:grid;place-items:center;text-align:center;padding:120px 20px 80px;overflow:hidden}
.hero .txt{position:relative;z-index:2;max-width:1100px}
.hero p{max-width:520px;margin:28px auto 32px;color:var(--mut);font-size:18px}
.cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.fl{position:absolute;z-index:1;will-change:transform}
.fl .c{animation:bob 7s ease-in-out infinite;animation-delay:var(--dl,0s)}
@keyframes bob{50%{transform:translateY(-14px)}}
.c{background:var(--card);border-radius:18px;padding:14px 16px;min-width:188px;box-shadow:0 18px 40px -18px rgba(15,19,25,.28),0 0 0 1px var(--line);text-align:left;font-size:14px;line-height:1.35}
.c b{display:block;font-weight:600;font-size:15px;letter-spacing:-.01em}
.c small{color:var(--mut);font-size:13px}
.bar{display:block;width:34px;height:5px;border-radius:5px;margin-bottom:10px;background:var(--k,var(--blue))}
.chip{display:inline-block;margin-top:8px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;color:#fff;background:var(--k,var(--red))}
.c.solid{background:var(--k);color:#fff;box-shadow:none}.c.solid small{color:rgba(255,255,255,.8)}
section{padding:clamp(80px,12vw,180px) clamp(20px,5vw,64px)}
.wrap{max-width:1280px;margin:0 auto}
.feat{display:grid;grid-template-columns:1.1fr 1fr;gap:clamp(24px,5vw,80px);align-items:center}
.feat p.lead{color:var(--mut);max-width:380px;margin:24px 0 0}
.list{margin-top:40px;display:grid}
.list button{all:unset;cursor:pointer;font-size:clamp(34px,5.4vw,78px);font-weight:500;letter-spacing:-.05em;line-height:1.05;color:var(--line);transition:color .3s,transform .3s;display:block;padding:2px 0}
.list button:hover{color:var(--mut)}
.list button[aria-selected="true"]{color:var(--fg);transform:translateX(18px)}
.list button[aria-selected="true"]::before{content:"→ ";}
.stage{position:relative;aspect-ratio:4/5;max-height:640px;border-radius:28px;background:var(--card);box-shadow:inset 0 0 0 1px var(--line);display:grid;place-items:center;overflow:hidden}
.stage .c{min-width:240px;font-size:16px;padding:20px;animation:pop .5s cubic-bezier(.2,.9,.3,1.2)}
.stage .c b{font-size:22px;letter-spacing:-.03em;margin-bottom:4px}
@keyframes pop{from{opacity:0;transform:scale(.9) rotate(-3deg)}}
.cap{position:absolute;left:24px;right:24px;bottom:22px;color:var(--mut);font-size:15px}
.dark{background:var(--ink);color:var(--onink)}
.dark .mut{color:color-mix(in srgb,var(--onink) 60%,transparent)}
.cf{display:grid;grid-template-columns:1fr 1fr;gap:clamp(24px,6vw,96px);align-items:center}
.day{position:relative;height:300px;margin-top:12px;background:repeating-linear-gradient(#0000 0 59px,color-mix(in srgb,var(--onink) 16%,transparent) 59px 60px);border-radius:18px;padding:0 0 0 54px}
.day span.h{position:absolute;left:0;font-size:13px;opacity:.55;transform:translateY(-9px)}
.blk{position:absolute;border-radius:14px;padding:10px 14px;font-size:14px;color:#fff;line-height:1.3}
.blk b{display:block;font-weight:600}
.a{left:54px;width:calc(52% - 54px);top:0;height:120px;background:var(--blue)}
.b{left:46%;right:0;top:60px;height:120px;background:var(--violet);animation:shake 3.2s infinite}
@keyframes shake{0%,86%,100%{transform:none}90%{transform:translateX(-5px)}94%{transform:translateX(5px)}}
.zone{position:absolute;left:46%;width:calc(6% + 0px);right:auto;top:60px;height:60px;background:repeating-linear-gradient(135deg,var(--red) 0 6px,#0000 6px 12px);z-index:2;border-radius:6px}
.alert{margin-top:18px;display:inline-flex;gap:10px;align-items:center;padding:10px 16px;border-radius:14px;background:var(--red);color:#fff;font-weight:600;font-size:15px}
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-top:64px}
.steps div{border-top:1px solid var(--line);padding-top:18px}
.steps b{display:block;font-size:22px;letter-spacing:-.03em;margin:6px 0 8px;font-weight:600}
.steps span{color:var(--mut);font-size:14px}.steps p{margin:0;color:var(--mut);font-size:15px}
.mq{overflow:hidden;padding:20px 0 0;mask-image:linear-gradient(90deg,#0000,#000 8%,#000 92%,#0000)}
.mq .row{display:flex;gap:16px;width:max-content;animation:run 38s linear infinite}
.mq .row.r{animation-direction:reverse;margin-top:16px;animation-duration:46s}
.mq:hover .row{animation-play-state:paused}
@keyframes run{to{transform:translateX(-50%)}}
.mq .c{min-width:220px}
.end{text-align:center;padding-bottom:120px}
.end p{color:var(--mut);margin:24px 0 32px}
footer{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:22px clamp(20px,5vw,64px) 28px;font-size:14px;color:var(--mut);border-top:1px solid var(--line)}
@media (max-width:860px){.links{display:none}.feat,.cf{grid-template-columns:1fr}.steps{grid-template-columns:1fr 1fr}.fl.hm{display:none}.stage{aspect-ratio:1}}
@media (prefers-reduced-motion:reduce){.fl .c,.mq .row,.b{animation:none}html{scroll-behavior:auto}}
</style>
@endverbatim
</head>
<body>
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

<header class="hero" id="atas">
  <div class="fl" data-d="0.5" data-r="-6" style="left:5%;top:20%"><div class="c" style="--k:var(--blue)"><span class="bar"></span><b>Basis Data</b><small>08.00 sampai 09.40, R. 3.2</small></div></div>
  <div class="fl" data-d="1.1" data-r="5" style="left:18%;top:62%"><div class="c solid" style="--k:var(--amber);--dl:-2s"><b>Laporan Final PWBF</b><small>Deadline besok, 23.59</small><span class="chip" style="background:#0f1319">H-1</span></div></div>
  <div class="fl hm" data-d="0.8" data-r="-3" style="left:3%;top:48%"><div class="c" style="--dl:-4s"><span class="bar" style="--k:var(--green)"></span><b>Pemrograman Web</b><small>10.00 sampai 11.40, Lab 1</small></div></div>
  <div class="fl" data-d="0.6" data-r="7" style="right:6%;top:18%"><div class="c" style="--dl:-1s"><span class="bar" style="--k:var(--violet)"></span><b>Rapat BEM</b><small>09.00 sampai 11.00, Aula</small></div></div>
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
</header>

<section id="fitur">
  <div class="wrap feat">
    <div>
      <h2>Mulai dari yang penting.</h2>
      <p class="lead">Pilih satu bagian untuk melihat bentuknya. Semua data hanya terlihat oleh akunmu.</p>
      <div class="list" role="tablist" id="list"></div>
    </div>
    <div class="stage" id="stage" aria-live="polite"></div>
  </div>
</section>

<section class="dark" id="bentrok">
  <div class="wrap cf">
    <div>
      <h2>Bentrok? Langsung ketahuan.</h2>
      <p class="mut" style="max-width:420px;margin:24px 0 0">Kuliah dan agenda yang jamnya tumpang tindih ditandai merah, lengkap dengan nama kegiatan yang bertabrakan. Kegiatan yang berurutan, misalnya selesai 10.00 lalu mulai 10.00, tidak dihitung bentrok.</p>
      <div class="alert">Basis Data × Rapat BEM, 09.00 sampai 09.40</div>
    </div>
    <div class="day" aria-label="Contoh jadwal hari Senin dengan dua kegiatan bentrok">
      <span class="h" style="top:0">08.00</span><span class="h" style="top:60px">09.00</span><span class="h" style="top:120px">10.00</span><span class="h" style="top:180px">11.00</span><span class="h" style="top:240px">12.00</span>
      <div class="blk a"><b>Basis Data</b>08.00 sampai 10.00</div>
      <div class="blk b"><b>Rapat BEM</b>09.00 sampai 11.00</div>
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

@verbatim
<script>
const F=[
 {t:"Jadwal",d:"Jadwal kuliah mingguan per hari, jam, dan ruangan.",h:'<span class="bar" style="--k:var(--blue)"></span><b>Basis Data</b><small>Senin, 08.00 sampai 09.40<br>R. 3.2, 3 SKS</small>'},
 {t:"Tugas",d:"Deadline, prioritas, status, dan pencarian.",h:'<span class="bar" style="--k:var(--amber)"></span><b>Laporan Final PWBF</b><small>Prioritas tinggi, belum selesai<br>Estimasi 6 jam</small><span class="chip" style="--k:var(--amber)">Deadline besok</span>'},
 {t:"Pengingat",d:"Muncul otomatis H-3, H-1, dan hari H.",h:'<span class="bar" style="--k:var(--ink)"></span><b>Pengingat H-1</b><small>Laporan Final PWBF jatuh tempo besok pukul 23.59</small>'},
 {t:"Agenda",d:"Kegiatan organisasi lengkap dengan tanggal dan lokasi.",h:'<span class="bar" style="--k:var(--violet)"></span><b>Rapat BEM</b><small>Rabu, 09.00 sampai 11.00<br>Aula Utama</small>'},
 {t:"Bentrok",d:"Jam tumpang tindih ditandai merah.",h:'<span class="bar" style="--k:var(--red)"></span><b style="color:var(--red)">Jadwal bentrok</b><small>Basis Data bertabrakan dengan Rapat BEM</small>'},
 {t:"Dashboard",d:"Semuanya ringkas untuk 7 hari ke depan.",h:'<span class="bar" style="--k:var(--green)"></span><b>7 hari ke depan</b><small>12 kegiatan, 3 tugas mendekati deadline<br>1 jadwal bentrok</small>'}
];
const list=document.getElementById('list'),stage=document.getElementById('stage');let cur=0,timer;
F.forEach((f,i)=>{const b=document.createElement('button');b.textContent=f.t;b.setAttribute('role','tab');b.onclick=()=>{pick(i);clearInterval(timer)};list.appendChild(b)});
function pick(i){cur=i;[...list.children].forEach((b,j)=>b.setAttribute('aria-selected',j===i));const f=F[i];stage.innerHTML='<div class="c">'+f.h+'</div><div class="cap">'+f.d+'</div>'}
pick(0);timer=setInterval(()=>pick((cur+1)%F.length),3200);
const cards=[['Basis Data','Senin 08.00','--blue'],['Laporan PWBF','H-1','--amber'],['Rapat BEM','Rabu 09.00','--violet'],['Pemrograman Web','Selasa 10.00','--green'],['Kuis Statistika','H-3','--red'],['Makalah Etika','Selesai','--ink']];
['r1','r2'].forEach((id,n)=>{const el=document.getElementById(id);const set=(n?[...cards].reverse():cards);el.innerHTML=[...set,...set,...set,...set].map(c=>'<div class="c"><span class="bar" style="--k:var('+c[2]+')"></span><b>'+c[0]+'</b><small>'+c[1]+'</small></div>').join('')});
const fl=[...document.querySelectorAll('.fl')];let mx=0,my=0,sy=0,q=0;
function draw(){q=0;fl.forEach(e=>{const d=+e.dataset.d,r=+e.dataset.r;e.style.transform='translate3d('+(mx*d*36)+'px,'+(my*d*36-sy*d*.3)+'px,0) rotate('+(r+sy*d*.012)+'deg)'})}
function ask(){if(!q){q=1;requestAnimationFrame(draw)}}
if(!matchMedia('(prefers-reduced-motion: reduce)').matches){
addEventListener('scroll',()=>{sy=Math.min(scrollY,innerHeight*1.2);ask()},{passive:true});
addEventListener('pointermove',e=>{mx=e.clientX/innerWidth-.5;my=e.clientY/innerHeight-.5;ask()})}
draw();
</script>
@endverbatim
</body>
</html>