<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KampusKu — jadwal, tugas, dan organisasi dalam satu tempat</title>
    <meta name="description" content="KampusKu menyatukan jadwal kuliah, tugas, dan agenda organisasi, lengkap dengan pengingat deadline dan penanda jadwal yang bentrok.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#f5f5f7; --ink:#0b0b0d; --muted:#55555c; --card:#fff; --line:#e4e4e8; --accent:#2f5bff; --danger:#e5484d; }
        * { box-sizing:border-box; margin:0; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif; background:var(--bg); color:var(--ink); -webkit-font-smoothing:antialiased; overflow-x:hidden; }
        a { color:inherit; text-decoration:none; }

        /* Navbar kapsul */
        .nav { position:fixed; top:16px; left:50%; transform:translateX(-50%); width:min(1180px,calc(100% - 32px)); z-index:20;
               display:flex; align-items:center; justify-content:space-between; gap:16px; padding:10px 12px 10px 18px;
               background:rgba(255,255,255,.8); backdrop-filter:blur(14px); border:1px solid var(--line); border-radius:999px; }
        .logo { font-weight:700; font-size:20px; letter-spacing:-.02em; display:flex; align-items:center; gap:8px; }
        .logo i { width:26px; height:26px; border-radius:8px; background:var(--ink); display:inline-block; }
        .links { display:flex; gap:28px; font-size:15px; }
        .links a:hover { opacity:.6; }
        .actions { display:flex; align-items:center; gap:14px; font-size:15px; }
        .btn { display:inline-flex; align-items:center; gap:8px; background:var(--ink); color:#fff; padding:11px 20px; border-radius:999px; font-weight:500; font-size:15px; transition:transform .2s; }
        .btn:hover { transform:translateY(-1px); }
        .btn.ghost { background:transparent; color:var(--ink); border:1px solid var(--ink); }

        /* Hero */
        .hero { position:relative; min-height:100vh; padding:150px 40px 80px; }
        h1 { font-size:clamp(46px,9.2vw,150px); line-height:.92; letter-spacing:-.045em; font-weight:500; display:flex; justify-content:space-between; gap:24px; position:relative; z-index:2; }
        h1 span:last-child { text-align:right; }
        .lede { position:absolute; left:min(30%,520px); bottom:90px; max-width:360px; font-weight:600; font-size:17px; line-height:1.3; z-index:2; }
        .lede p + p { margin-top:26px; }
        .cta { margin-top:28px; display:flex; gap:12px; flex-wrap:wrap; }
        .note { margin-top:18px; font-weight:600; font-size:15px; }

        /* Kartu melayang */
        .cards { display:contents; }
        .float { position:absolute; z-index:1; background:var(--card); border:1px solid var(--line); border-radius:16px; padding:14px 16px; width:230px;
                 box-shadow:0 18px 50px rgba(20,20,40,.12); animation:drift 9s ease-in-out infinite; }
        .float small { display:block; font-size:12px; color:var(--muted); margin-bottom:4px; }
        .float b { font-size:15px; font-weight:600; }
        .float em { font-style:normal; display:inline-block; margin-top:8px; font-size:12px; font-weight:600; padding:3px 10px; border-radius:999px; background:#eef2ff; color:var(--accent); }
        .float.bad { border-color:var(--danger); background:#fff5f5; }
        .float.bad em { background:#ffe3e4; color:var(--danger); }
        .f1 { left:5%;  top:48%; --r:-14deg; transform:rotate(-14deg); }
        .f2 { left:26%; top:36%; --r:8deg;   transform:rotate(8deg);  animation-delay:-2s; filter:blur(.4px); }
        .f3 { left:47%; top:44%; --r:-6deg;  transform:rotate(-6deg); animation-delay:-4s; }
        .f4 { right:20%; top:38%; --r:12deg; transform:rotate(12deg); animation-delay:-1s; }
        .f5 { right:4%; top:58%; --r:-10deg; transform:rotate(-10deg); animation-delay:-5s; }
        @keyframes drift { 0%,100% { translate:0 0; } 50% { translate:0 -18px; } }

        /* Bagian bawah */
        section { padding:110px 40px; max-width:1180px; margin:0 auto; }
        h2 { font-size:clamp(34px,5vw,64px); letter-spacing:-.035em; font-weight:500; line-height:1; margin-bottom:18px; }
        .sub { color:var(--muted); font-size:19px; max-width:560px; line-height:1.4; }
        .steps { margin-top:56px; display:grid; grid-template-columns:repeat(4,1fr); gap:16px; }
        .step { background:var(--card); border:1px solid var(--line); border-radius:22px; padding:26px; min-height:210px; }
        .step span { font-size:13px; color:var(--muted); font-weight:600; }
        .step h3 { margin:34px 0 8px; font-size:20px; letter-spacing:-.02em; }
        .step p { color:var(--muted); font-size:15px; line-height:1.4; }
        .demo { margin-top:56px; background:var(--card); border:1px solid var(--line); border-radius:26px; padding:28px; display:grid; gap:10px; }
        .row { display:flex; gap:12px; align-items:center; flex-wrap:wrap; padding:12px 16px; border-radius:12px; background:var(--bg); font-size:15px; }
        .row.bad { background:#fff5f5; border:1px solid var(--danger); }
        .row code { font-family:ui-monospace,monospace; }
        .row .tag { margin-left:auto; font-size:12px; font-weight:600; color:var(--danger); }
        .final { text-align:center; padding-bottom:140px; }
        .final .cta { justify-content:center; }
        footer { border-top:1px solid var(--line); padding:28px 40px; text-align:center; color:var(--muted); font-size:14px; }

        @media (max-width:1100px) {
            .links { display:none; }
            .hero { min-height:auto; padding:120px 24px 60px; }
            h1 { flex-direction:column; font-size:clamp(44px,12vw,110px); }
            h1 span:last-child { text-align:left; }
            .cards { display:flex; flex-wrap:wrap; gap:16px; margin:44px 0 36px; }
            .float { position:relative; left:auto; right:auto; top:auto; width:calc(50% - 8px); min-width:180px; animation-duration:11s; }
            .f1 { transform:rotate(-4deg); } .f2 { transform:rotate(3deg); } .f3 { transform:rotate(-2deg); } .f4 { transform:rotate(4deg); }
            .f5 { display:none; }
            .lede { position:static; max-width:420px; }
            .steps { grid-template-columns:1fr 1fr; }
            section { padding:80px 24px; }
        }
        @media (max-width:520px) { .steps { grid-template-columns:1fr; } .actions .signin { display:none; } .float { width:100%; } }
        @media (prefers-reduced-motion:reduce) { .float { animation:none; } html { scroll-behavior:auto; } }
    </style>
</head>
<body>
@php $canLogin = Route::has('login'); $canRegister = Route::has('register'); @endphp

<header class="nav">
    <a href="{{ url('/') }}" class="logo"><i></i> KampusKu</a>
    <nav class="links">
        <a href="#fitur">Fitur</a>
        <a href="#bentrok">Deteksi bentrok</a>
        <a href="#mulai">Mulai</a>
    </nav>
    <div class="actions">
        @auth
            <a class="btn" href="{{ route('dashboard') }}">Buka dashboard →</a>
        @else
            @if ($canLogin) <a class="signin" href="{{ route('login') }}">Masuk</a> @endif
            @if ($canRegister) <a class="btn" href="{{ route('register') }}">Daftar gratis →</a> @endif
        @endauth
    </div>
</header>

<main>
    <div class="hero">
        <h1>
            <span>Kuliah sudah<br>padat.</span>
            <span>Sekarang atur<br>(rapi)</span>
        </h1>

        <div class="cards">
        <div class="float f1"><small>Senin · Ruang B2</small><b>Pemrograman Web</b><br><em>08:00 – 10:00</em></div>
        <div class="float f2 bad"><small>Agenda · BEM</small><b>Rapat evaluasi</b><br><em>Bentrok dengan kuliah</em></div>
        <div class="float f3"><small>Tugas · Deadline besok</small><b>Laporan praktikum</b><br><em>Prioritas tinggi</em></div>
        <div class="float f4"><small>Pengingat H-1</small><b>Kumpulkan laporan</b><br><em>23:59</em></div>
        <div class="float f5"><small>7 hari ke depan</small><b>9 kegiatan</b><br><em>1 bentrok</em></div>
        </div>

        <div class="lede">
            <p>KampusKu menyatukan jadwal kuliah, tugas, dan agenda organisasi dalam satu dashboard.</p>
            <p>Catat sekali. Lihat semuanya. Tahu persis kalau ada yang bertabrakan.</p>
            <div class="cta">
                @auth
                    <a class="btn" href="{{ route('dashboard') }}">Buka dashboard →</a>
                @else
                    @if ($canRegister) <a class="btn" href="{{ route('register') }}">Mulai sekarang →</a> @endif
                    @if ($canLogin) <a class="btn ghost" href="{{ route('login') }}">Masuk</a> @endif
                @endauth
            </div>
            <p class="note">Gratis untuk mahasiswa</p>
        </div>
    </div>

    <section id="fitur">
        <h2>Semua yang kamu butuhkan, → di satu tempat</h2>
        <p class="sub">Empat langkah dari berantakan jadi terkendali.</p>
        <div class="steps">
            <div class="step"><span>01</span><h3>Catat jadwal kuliah</h3><p>Mata kuliah, hari, jam, dan ruangan. Sekali isi, tampil tiap minggu.</p></div>
            <div class="step"><span>02</span><h3>Tambah tugas</h3><p>Deadline, prioritas, dan status. Hubungkan dengan mata kuliahnya.</p></div>
            <div class="step"><span>03</span><h3>Atur agenda organisasi</h3><p>Rapat dan kegiatan organisasi masuk ke kalender yang sama.</p></div>
            <div class="step"><span>04</span><h3>Dapat pengingat</h3><p>Pengingat otomatis H-3, H-1, dan hari-H sebelum deadline.</p></div>
        </div>
    </section>

    <section id="bentrok">
        <h2>Bentrok? Langsung <br>ketahuan (merah)</h2>
        <p class="sub">Kuliah dan agenda yang jamnya tumpang tindih ditandai di dashboard, lengkap dengan nama kegiatan yang bertabrakan.</p>
        <div class="demo">
            <div class="row bad"><code>08:00–10:00</code> <b>Pemrograman Web</b> <span class="tag">Bentrok: Rapat evaluasi</span></div>
            <div class="row bad"><code>09:30–11:00</code> <b>Rapat evaluasi</b> <span class="tag">Bentrok: Pemrograman Web</span></div>
            <div class="row"><code>13:00–14:30</code> <b>Basis Data</b></div>
        </div>
    </section>

    <section id="mulai" class="final">
        <h2>Atur semester kamu. <br>Mulai dari (sekarang)</h2>
        <p class="sub" style="margin:0 auto;">Tanpa setup rumit. Daftar, isi jadwal, selesai.</p>
        <div class="cta">
            @auth
                <a class="btn" href="{{ route('dashboard') }}">Buka dashboard →</a>
            @else
                @if ($canRegister) <a class="btn" href="{{ route('register') }}">Buat akun →</a> @endif
                @if ($canLogin) <a class="btn ghost" href="{{ route('login') }}">Sudah punya akun</a> @endif
            @endauth
        </div>
    </section>
</main>

<footer>© {{ date('Y') }} KampusKu · Proyek akhir Pemrograman Web Berbasis Framework</footer>
</body>
</html>