<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>KampusKu: fitur</title>
<meta name="description" content="Fitur KampusKu: jadwal kuliah, tugas, pengingat deadline, agenda organisasi, deteksi jadwal bentrok, dan dashboard.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
<script>
window.HOME="{{ url('/') }}";window.FITUR=s=>"{{ url('/fitur') }}/"+s;
window.REG="{{ route('register') }}";window.LOGIN="{{ route('login') }}";window.DASH="{{ route('dashboard') }}";
window.AUTH=@json(auth()->check());window.SLUG=@json($slug);
</script>
@verbatim
<style>
:root{color-scheme:light;--bg:#fff;--fg:#0f1319;--mut:#6a7280;--line:#e2e5ea;--ink:#0f1319;--red:#e5312b;--blue:#2f4bff;--green:#12a36b;--amber:#f2a516;--violet:#8a52f0;--k:var(--blue);box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:var(--bg);color:var(--fg);font:400 17px/1.5 "Schibsted Grotesk",system-ui,-apple-system,"Segoe UI",sans-serif;overflow-x:hidden}
a{color:inherit;text-decoration:none}button{font:inherit;color:inherit}
:focus-visible{outline:2px solid var(--blue);outline-offset:3px;border-radius:8px}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--bg);z-index:30}
nav{position:fixed;top:calc(14px + env(safe-area-inset-top,0px));left:50%;transform:translateX(-50%);width:min(1240px,calc(100% - 28px));height:60px;display:flex;align-items:center;justify-content:space-between;padding:0 10px 0 22px;border-radius:999px;background:rgba(255,255,255,.78);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);box-shadow:0 0 0 1px var(--line),0 14px 34px -18px rgba(15,19,25,.3);z-index:20}
.logo{font-weight:600;font-size:20px;letter-spacing:-.03em;display:flex;align-items:center;gap:8px}
.logo i{width:22px;height:22px;border-radius:7px;background:var(--ink);display:grid;place-items:center}.logo i::after{content:"";width:8px;height:8px;border-radius:50%;background:#fff}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;background:var(--ink);color:#fff;font-weight:500;font-size:15px;border:0;cursor:pointer;transition:transform .15s}
.btn:hover{transform:translateY(-2px)}.btn:active{transform:scale(.96)}.btn.ghost{background:transparent;color:var(--fg);box-shadow:inset 0 0 0 1px var(--line)}.btn.sm{padding:9px 18px}
.wrap{max-width:1280px;margin:0 auto;padding:0 clamp(20px,5vw,64px)}
.hero2{padding-top:150px;padding-bottom:56px}
.back{font-size:15px;color:var(--mut)}.back:hover{color:var(--fg)}
.acc{display:block;width:64px;height:9px;border-radius:9px;background:var(--k);margin:36px 0 28px}
h1,h2{font-weight:500;letter-spacing:-.055em;line-height:.95;margin:0}
h1{font-size:clamp(44px,8.4vw,128px);max-width:1100px}h2{font-size:clamp(34px,5.4vw,80px)}
.lead{max-width:560px;color:var(--mut);font-size:19px;margin:28px 0 32px}
.dm{background:#f3f4f6;border-radius:28px;padding:clamp(20px,4vw,48px);display:grid;grid-template-columns:1fr 1.3fr;gap:clamp(20px,4vw,56px);align-items:start}
.dm h3{margin:0 0 10px;font-weight:600;font-size:26px;letter-spacing:-.03em}.dm p{margin:0;color:var(--mut)}
.box{background:#fff;border-radius:20px;padding:20px;box-shadow:0 0 0 1px var(--line);min-height:330px}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.chip2{border:0;background:#f3f4f6;border-radius:999px;padding:8px 16px;cursor:pointer;font-size:15px;font-weight:500}
.chip2.on{background:var(--k);color:#fff}
.c{background:#fff;border-radius:16px;padding:14px 16px;box-shadow:0 0 0 1px var(--line);font-size:14px;line-height:1.35;text-align:left}
.c b{display:block;font-weight:600;font-size:16px;letter-spacing:-.01em}.c small{color:var(--mut);font-size:13px}
.bar{display:block;width:34px;height:5px;border-radius:5px;margin-bottom:9px;background:var(--k)}
.rows{display:grid;gap:10px}.rows .c{width:100%}
.row2{display:flex;align-items:center;gap:12px;cursor:pointer;width:100%;border:0;font:inherit}
.row2 i{width:22px;height:22px;border-radius:7px;box-shadow:inset 0 0 0 2px var(--line);flex:none;display:grid;place-items:center;font-style:normal;color:#fff;font-size:14px}
.row2.done i{background:var(--green);box-shadow:none}.row2.done b{text-decoration:line-through;color:var(--mut)}
.prog{height:8px;border-radius:8px;background:#eceef2;overflow:hidden;margin:6px 0 8px}.prog i{display:block;height:100%;background:var(--green);transition:width .3s}
.rem{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:18px 0 14px}.rem .c.on{background:var(--ink);color:#fff;box-shadow:none}.rem .c.on small{color:rgba(255,255,255,.7)}
input[type=range]{width:100%;accent-color:var(--ink)}.msg{font-weight:500;margin:0}
.day{position:relative;height:300px;background:repeating-linear-gradient(#0000 0 59px,var(--line) 59px 60px);padding-left:54px}
.day .h{position:absolute;left:0;font-size:13px;color:var(--mut);transform:translateY(-9px)}
.blk{position:absolute;border-radius:14px;padding:10px 14px;font-size:14px;color:#fff;line-height:1.3}.blk b{display:block}
.a{left:54px;width:calc(52% - 54px);top:0;height:120px;background:var(--blue)}.b{left:46%;right:0;top:60px;height:120px;background:var(--violet);cursor:grab;touch-action:none;user-select:none;transition:top .12s}
.zone{position:absolute;left:46%;width:6%;background:repeating-linear-gradient(135deg,var(--red) 0 6px,#0000 6px 12px);border-radius:6px;pointer-events:none;z-index:2}
.alert{margin-top:16px;display:inline-block;padding:10px 16px;border-radius:14px;background:var(--red);color:#fff;font-weight:600;font-size:15px;transition:background .25s}.alert.ok{background:var(--green)}
.wk{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;align-items:end;height:120px;margin-bottom:14px}
.wk button{border:0;border-radius:12px;background:#eceef2;cursor:pointer;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;padding-bottom:8px;font-weight:500;font-size:14px}
.wk button i{display:block;width:100%;border-radius:12px 12px 0 0;background:var(--k);opacity:.25;margin-bottom:6px}.wk button.on{background:#e4e8ff}.wk button.on i{opacity:1}
.pts{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;margin-top:80px}
.pts div{border-top:1px solid var(--line);padding-top:18px}.pts b{display:block;font-size:22px;letter-spacing:-.03em;margin-bottom:8px;font-weight:600}.pts p{margin:0;color:var(--mut)}
.oth{margin-top:96px}.oth a{display:block;font-size:clamp(28px,4.4vw,60px);font-weight:500;letter-spacing:-.05em;line-height:1.1;color:var(--line);transition:color .2s}.oth a:hover{color:var(--fg)}
.end{text-align:center;padding:140px 20px 110px}.end p{color:var(--mut);margin:22px 0 30px}.cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
footer{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:22px clamp(20px,5vw,64px) 28px;font-size:14px;color:var(--mut);border-top:1px solid var(--line)}
@media (max-width:860px){.dm,.pts{grid-template-columns:1fr}.rem{grid-template-columns:1fr}}
@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
</style>
@endverbatim
</head>
<body>
<nav>
  <a class="logo" id="home" href="#"><i></i>KampusKu</a>
  <div style="display:flex;gap:8px;align-items:center" id="navr"></div>
</nav>
<main id="app"></main>
<footer><span>© 2026 KampusKu</span><span>Proyek akhir PWBF, dibuat dengan Laravel 13</span></footer>
@verbatim
<script>
const HOME=window.HOME||'/',FITUR=window.FITUR||(s=>'#'+s),REG=window.REG||'#',LOGIN=window.LOGIN||'#',DASH=window.DASH||'#',AUTH=!!window.AUTH;
const PG={
jadwal:{n:'Jadwal',k:'--blue',h:'Satu minggu kuliah, sekali lihat.',p:'Isi hari, jam, dan ruangan satu kali. KampusKu menyusunnya per hari, jadi kamu tahu kuliah berikutnya tanpa membuka grup kelas.',dt:'Coba pilih hari',dd:'Tiap mata kuliah punya warna sendiri. Pilih hari untuk melihat urutannya.',pts:[['Jadwal mingguan','Hari, jam mulai, jam selesai, dan ruangan untuk setiap mata kuliah.'],['Mata kuliah berwarna','Kode, nama, SKS, dosen, dan warna disimpan sekali, lalu dipakai di semua halaman.'],['Terhubung ke tugas','Setiap tugas bisa dikaitkan ke mata kuliahnya.']]},
tugas:{n:'Tugas',k:'--amber',h:'Tugas selesai satu per satu.',p:'Catat deadline, prioritas, dan estimasi waktu pengerjaan. Cari atau saring daftar saat tugasnya mulai menumpuk.',dt:'Coba centang tugasnya',dd:'Klik sebuah tugas untuk menandainya selesai, atau saring daftarnya.',pts:[['Deadline dan prioritas','Setiap tugas punya deadline, prioritas, status, dan estimasi pengerjaan.'],['Cari dan saring','Cari lewat kata kunci, prioritas, status, atau rentang tanggal.'],['Per mata kuliah','Tugas terhubung ke mata kuliahnya, jadi mudah ditelusuri.']]},
pengingat:{n:'Pengingat',k:'--ink',h:'Deadline tidak lagi datang tiba-tiba.',p:'Tugas yang belum selesai mendapat pengingat otomatis tiga hari, satu hari, dan pada hari deadline.',dt:'Geser sisa harinya',dd:'Lihat kapan tiap pengingat dibuat saat deadline makin dekat.',pts:[['H-3, H-1, dan hari H','Tiga pengingat untuk setiap tugas yang belum selesai.'],['Berjalan sendiri','Perintah reminders:send dijadwalkan setiap hari pukul 06.00.'],['Tidak dobel','Satu tugas hanya mendapat satu pengingat untuk tiap tingkat.']]},
agenda:{n:'Agenda',k:'--violet',h:'Organisasi jalan, kuliah tetap aman.',p:'Catat organisasi yang kamu ikuti beserta kegiatannya: tanggal, jam, dan lokasi. Semuanya muncul bersama jadwal kuliah.',dt:'Coba saring organisasi',dd:'Pilih organisasi untuk melihat kegiatannya saja.',pts:[['Organisasi dan kegiatan','Tambah organisasi, lalu kegiatan dengan tanggal, jam, dan lokasi.'],['Satu daftar dengan kuliah','Agenda tampil berdampingan dengan jadwal kuliah di dashboard.'],['Dicek bentrok','Agenda dibandingkan dengan jadwal kuliah dan kegiatan lain.']]},
bentrok:{n:'Bentrok',k:'--red',h:'Bentrok ketahuan sebelum terjadi.',p:'Kuliah atau agenda yang jamnya tumpang tindih ditandai merah, lengkap dengan nama kegiatan yang bertabrakan.',dt:'Coba geser kartunya',dd:'Seret kartu Rapat BEM naik atau turun, atau pakai tombol panah.',pts:[['Tanda merah','Kegiatan yang jamnya tumpang tindih langsung ditandai.'],['Nama yang bertabrakan','Kamu tahu persis kegiatan mana yang saling bentrok.'],['Berurutan itu aman','Selesai pukul 10.00 lalu mulai 10.00 tidak dihitung bentrok.']]},
dashboard:{n:'Dashboard',k:'--green',h:'Semuanya untuk 7 hari ke depan.',p:'Satu layar untuk jadwal kuliah, agenda, tugas yang mendekati deadline, dan pengingat yang belum dibaca.',dt:'Coba pilih hari',dd:'Lihat isi tiap hari. Hari yang bentrok ditandai.',pts:[['Jadwal 7 hari','Kuliah dan agenda digabung dalam satu daftar per hari.'],['Tugas mendekati deadline','Tugas belum selesai yang deadline-nya dalam seminggu.'],['Pengingat belum dibaca','Pengingat baru muncul di sini sampai kamu membacanya.']]}
};
const cd=(t,s,k)=>'<div class="c" style="--k:var('+(k||'--blue')+')"><span class="bar"></span><b>'+t+'</b><small>'+s+'</small></div>';
const tabs=(el,items,on,fn)=>{el.innerHTML='';items.forEach(t=>{const b=document.createElement('button');b.className='chip2';b.textContent=t;b.onclick=()=>fn(t);el.appendChild(b)});const s=t=>[...el.children].forEach(b=>b.classList.toggle('on',b.textContent===t));return s};
const DEMO={
jadwal(el){const D={Sen:[['Basis Data','08.00 sampai 09.40, R. 3.2','--blue'],['Statistika','13.00 sampai 14.40, R. 1.1','--red']],Sel:[['Pemrograman Web','10.00 sampai 11.40, Lab 1','--green']],Rab:[['Basis Data','10.00 sampai 11.40, R. 3.2','--blue'],['Etika Profesi','13.00 sampai 14.40, R. 2.4','--amber']],Kam:[['Statistika','08.00 sampai 09.40, R. 1.1','--red'],['Pemrograman Web','10.00 sampai 11.40, Lab 1','--green']],Jum:[['Etika Profesi','09.00 sampai 10.40, R. 2.4','--amber']]};
el.innerHTML='<div class="tabs"></div><div class="rows"></div>';const tb=el.firstChild,rw=el.lastChild;let mark;const go=d=>{mark(d);rw.innerHTML=D[d].map(x=>cd(x[0],x[1],x[2])).join('')};mark=tabs(tb,Object.keys(D),0,go);go('Sen')},
tugas(el){const T=[['Laporan Final PWBF','Tinggi','Besok',0],['Kuis Statistika','Sedang','3 hari lagi',0],['Makalah Etika','Rendah','Jumat',1],['Rancang ERD Basis Data','Tinggi','Senin',0],['Resume Bab 4','Rendah','Minggu depan',0]];let fl='Semua';
el.innerHTML='<div class="tabs"></div><div class="prog"><i></i></div><small class="pt" style="color:var(--mut)"></small><div class="rows" style="margin-top:12px"></div>';const tb=el.children[0],pb=el.querySelector('.prog i'),pt=el.querySelector('.pt'),rw=el.lastChild;let mark;
const draw=()=>{mark(fl);const d=T.filter(t=>t[3]).length;pb.style.width=d/T.length*100+'%';pt.textContent=d+' dari '+T.length+' tugas selesai';rw.innerHTML='';T.forEach(t=>{if(fl=='Prioritas tinggi'&&t[1]!='Tinggi'||fl=='Belum selesai'&&t[3])return;const b=document.createElement('button');b.className='c row2'+(t[3]?' done':'');b.innerHTML='<i>'+(t[3]?'✓':'')+'</i><span><b>'+t[0]+'</b><small>Prioritas '+t[1].toLowerCase()+', '+t[2]+'</small></span>';b.onclick=()=>{t[3]^=1;draw()};rw.appendChild(b)})};
mark=tabs(tb,['Semua','Prioritas tinggi','Belum selesai'],0,v=>{fl=v;draw()});draw()},
pengingat(el){el.innerHTML='<label>Deadline tugas tinggal <b>3</b> hari lagi</label><input type="range" min="0" max="7" value="3" aria-label="Sisa hari"><div class="rem"></div><p class="msg"></p>';const rg=el.querySelector('input'),bb=el.querySelector('b'),rm=el.querySelector('.rem'),ms=el.querySelector('.msg'),L=[['H-3',3],['H-1',1],['Hari H',0]];
const u=()=>{const x=+rg.value;bb.textContent=x;rm.innerHTML=L.map(l=>'<div class="c'+(x<=l[1]?' on':'')+'"><b>'+l[0]+'</b><small>'+(x<=l[1]?'Sudah muncul':'Belum')+'</small></div>').join('');ms.textContent=(x==3||x==1||x==0)?'Pukul 06.00 hari ini, pengingat '+(x==3?'H-3':x==1?'H-1':'hari H')+' dibuat.':'Tidak ada pengingat baru hari ini.'};rg.oninput=u;u()},
agenda(el){const E=[['Rapat BEM','BEM','Rabu 09.00 sampai 11.00','Aula Utama'],['Latihan Paduan Suara','UKM Musik','Kamis 16.00 sampai 18.00','Studio 2'],['Seminar Himpunan','Himpunan TI','Sabtu 08.00 sampai 12.00','Auditorium'],['Kerja Bakti Kampus','BEM','Minggu 07.00 sampai 10.00','Taman Kampus']];
el.innerHTML='<div class="tabs"></div><div class="rows"></div>';const tb=el.firstChild,rw=el.lastChild;let mark;const go=o=>{mark(o);rw.innerHTML=E.filter(e=>o=='Semua'||e[1]==o).map(e=>cd(e[0],e[1]+', '+e[2]+', '+e[3],'--violet')).join('')};mark=tabs(tb,['Semua','BEM','UKM Musik','Himpunan TI'],0,go);go('Semua')},
bentrok(el){el.innerHTML='<div class="day"><span class="h" style="top:0">08.00</span><span class="h" style="top:60px">09.00</span><span class="h" style="top:120px">10.00</span><span class="h" style="top:180px">11.00</span><span class="h" style="top:240px">12.00</span><div class="blk a"><b>Basis Data</b>08.00 sampai 10.00</div><div class="blk b" tabindex="0" role="slider" aria-label="Waktu mulai Rapat BEM" aria-valuemin="0" aria-valuemax="180"><b>Rapat BEM</b><span></span></div><div class="zone"></div></div><div class="alert"></div>';
const B=el.querySelector('.b'),Z=el.querySelector('.zone'),AL=el.querySelector('.alert'),BT=B.querySelector('span'),tm=m=>{m+=480;return String(m/60|0).padStart(2,'0')+'.'+String(m%60).padStart(2,'0')};
const set=t=>{B.style.top=t+'px';BT.textContent=tm(t)+' sampai '+tm(t+120);B.setAttribute('aria-valuenow',t);if(t<120){Z.style.display='block';Z.style.top=t+'px';Z.style.height=(120-t)+'px';AL.classList.remove('ok');AL.textContent='Basis Data × Rapat BEM, '+tm(t)+' sampai 10.00'}else{Z.style.display='none';AL.classList.add('ok');AL.textContent=t==120?'Berurutan, tidak dihitung bentrok':'Tidak bentrok'}};
let t=60,y0,t0,dg=0;const cl=v=>Math.max(0,Math.min(180,v));B.onpointerdown=e=>{B.setPointerCapture(e.pointerId);dg=1;y0=e.clientY;t0=t};B.onpointermove=e=>{if(dg){t=cl(Math.round((t0+e.clientY-y0)/30)*30);set(t)}};B.onpointerup=B.onpointercancel=()=>dg=0;
B.onkeydown=e=>{if(e.key=='ArrowDown'||e.key=='ArrowUp'){e.preventDefault();t=cl(t+(e.key=='ArrowDown'?30:-30));set(t)}};set(60)},
dashboard(el){const W=[['Sen',[['Basis Data','08.00'],['Statistika','13.00']]],['Sel',[['Pemrograman Web','10.00'],['Kuis Statistika','Deadline']]],['Rab',[['Basis Data','10.00'],['Rapat BEM','09.00'],['Etika Profesi','13.00']],1],['Kam',[['Statistika','08.00'],['Laporan PWBF','Deadline']]],['Jum',[['Etika Profesi','09.00']]]];
el.innerHTML='<div class="wk"></div><div class="rows"></div>';const wk=el.firstChild,rw=el.lastChild;const go=i=>{[...wk.children].forEach((b,j)=>b.classList.toggle('on',j==i));const d=W[i];rw.innerHTML=(d[2]?'<div class="alert">1 jadwal bentrok pada hari ini</div>':'')+d[1].map(x=>cd(x[0],x[1],'--green')).join('')};
W.forEach((d,i)=>{const b=document.createElement('button');b.innerHTML='<i style="height:'+d[1].length*24+'px"></i>'+d[0];b.onclick=()=>go(i);wk.appendChild(b)});go(2)}
};
function render(){const sl=window.SLUG||location.hash.slice(1)||'jadwal',f=PG[sl]||PG.jadwal,s=PG[sl]?sl:'jadwal';
document.title='KampusKu: '+f.n;document.documentElement.style.setProperty('--k','var('+f.k+')');
document.getElementById('home').href=HOME;
document.getElementById('navr').innerHTML=AUTH?'<a class="btn sm" href="'+DASH+'">Buka dashboard</a>':'<a href="'+LOGIN+'" style="font-size:15px;padding:0 10px">Masuk</a><a class="btn sm" href="'+REG+'">Daftar</a>';
const cta=AUTH?'<a class="btn" href="'+DASH+'">Buka dashboard</a>':'<a class="btn" href="'+REG+'">Buat akun</a><a class="btn ghost" href="'+LOGIN+'">Saya sudah punya akun</a>';
document.getElementById('app').innerHTML='<section class="wrap hero2"><a class="back" href="'+HOME+'#fitur">← Semua fitur</a><span class="acc"></span><h1>'+f.h+'</h1><p class="lead">'+f.p+'</p><div class="cta" style="justify-content:flex-start">'+(AUTH?'<a class="btn" href="'+DASH+'">Buka dashboard</a>':'<a class="btn" href="'+REG+'">Coba '+f.n+' sekarang</a>')+'</div></section>'+
'<section class="wrap"><div class="dm"><div><h3>'+f.dt+'</h3><p>'+f.dd+'</p></div><div class="box" id="demo"></div></div>'+
'<div class="pts">'+f.pts.map(p=>'<div><b>'+p[0]+'</b><p>'+p[1]+'</p></div>').join('')+'</div>'+
'<div class="oth"><h2 style="margin-bottom:24px">Fitur lainnya</h2>'+Object.keys(PG).filter(k=>k!=s).map(k=>'<a href="'+FITUR(k)+'">'+PG[k].n+'</a>').join('')+'</div></section>'+
'<section class="end"><h2>Coba '+f.n+' di akunmu.</h2><p>Daftar dengan email, lalu isi mata kuliah dan jadwal pertamamu.</p><div class="cta">'+cta+'</div></section>';
DEMO[s](document.getElementById('demo'));scrollTo(0,0)}
addEventListener('hashchange',()=>{if(!window.SLUG)render()});render();
</script>
@endverbatim
</body>
</html>
