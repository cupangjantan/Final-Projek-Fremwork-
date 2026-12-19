# KampusKu — Sketsa Desain & Alur

**Dashboard Terpadu Jadwal Kuliah, Tugas, dan Agenda Organisasi Mahasiswa**

> Dokumen desain turunan dari `Kelompok 12_Project Planning & Repository.md` (Kelompok 12, Kelas D).
> Versi 1.0 · Desember 2026
>
> **Sketsa visual lengkap:** buka [`sketsa-desain-dan-alur-kampusku.html`](./sketsa-desain-dan-alur-kampusku.html) di browser. File tersebut berisi wireframe seluruh layar, diagram alur, palet warna, dan komponen; bisa dicetak menjadi PDF (Ctrl+P) untuk lampiran laporan.
>
> Anggota: Galeh Akbar Amando (L200240267) · Galih Widhianto Putra Arteleri (L200240280) · Yahya Hafid Aslam (L200240281)

---

## 1. Tujuan Dokumen

Dokumen ini menjabarkan rencana tampilan (wireframe low-fidelity) dan alur penggunaan KampusKu berdasarkan fitur **F-01 sampai F-12** pada dokumen perencanaan. Isinya:

- prinsip desain dan design system yang menjadi acuan tampilan;
- peta halaman dan navigasi;
- alur pengguna dan alur logika inti (validasi, bentrok, pengingat, dashboard);
- spesifikasi field, validasi, keadaan kosong, dan keputusan desain yang perlu dikonfirmasi tim;
- keterkaitan setiap fitur dengan layar yang mengimplementasikannya.

Wireframe sengaja dibuat low-fidelity: fokus pada susunan informasi, prioritas visual, dan interaksi, bukan pada penyelesaian akhir CSS.

---

## 2. Prinsip Desain

1. **Dashboard sebagai pusat.** Tiga jenis informasi waktu (kuliah, tugas, agenda organisasi) bertemu di satu halaman; halaman modul menjadi tempat mengelola data.
2. **Tiga jenis kegiatan, satu bahasa warna.** Kuliah = biru, Agenda = hijau, Tugas/blok pengerjaan = amber, bentrok/terlambat = merah. Warna selalu disertai label atau ikon agar tidak bergantung pada warna saja.
3. **Peringatan tidak diam-diam memblokir.** Bentrok jadwal ditampilkan sebagai peringatan yang jelas; pengguna dapat memilih *memperbaiki waktu* atau *tetap menyimpan* dengan sadar.
4. **Maksimal tiga klik menuju fitur utama.** Semua modul CRUD dapat dicapai dari sidebar (desktop) atau bottom navigation + sheet "Lainnya" (ponsel).
5. **Data milik pengguna sendiri.** Setiap query dibatasi `user_id` dan setiap aksi diotorisasi Policy; tombol aksi milik pengguna lain tidak pernah dirender.
6. **Selalu ada langkah berikutnya.** Setiap keadaan kosong, galat, dan peringatan menyertakan aksi yang jelas (tambah data, ubah waktu, reset filter, tandai dibaca).
7. **Responsif sejak awal.** Tabel menjadi daftar kartu di ponsel; form menjadi satu kolom; target sentuh minimal 44 px.

---

## 3. Design System

### 3.1 Palet Warna

| Peran | Kode | Pemakaian |
| :---- | :---- | :---- |
| Primary | `#4F46E5` | Tombol utama, menu aktif, tautan, fokus |
| Primary soft | `#EEF2FF` | Latar menu aktif dan badge |
| Latar halaman | `#F8FAFC` | Area konten |
| Permukaan | `#FFFFFF` | Kartu, topbar, sidebar |
| Teks utama | `#0F172A` | Judul dan isi |
| Teks sekunder | `#64748B` | Keterangan, metadata |
| Garis | `#E2E8F0` | Batas kartu, pemisah |
| Kuliah | `#2563EB` | Blok jadwal kuliah, badge "Kuliah" |
| Agenda | `#059669` | Blok agenda, badge "Agenda" |
| Tugas / blok pengerjaan | `#D97706` | Badge prioritas sedang, blok tugas di kalender |
| Bentrok / terlambat | `#DC2626` | Banner bentrok, outline blok bentrok, badge terlambat |
| Selesai | `#16A34A` | Status selesai, indikator progres |

Warna label mata kuliah dan organisasi (dipilih pengguna): biru `#2563EB`, hijau `#059669`, ungu `#7C3AED`, amber `#D97706`, pink `#DB2777`, toska `#0D9488`. Warna label dipakai sebagai titik/warna aksen pada nama mata kuliah atau organisasi, bukan sebagai warna jenis kegiatan di kalender.

| Status / level | Tampilan |
| :---- | :---- |
| Prioritas tinggi | Badge merah "Tinggi" |
| Prioritas sedang | Badge amber "Sedang" |
| Prioritas rendah | Badge abu "Rendah" |
| Status belum | Badge abu "Belum" |
| Status dikerjakan | Badge biru "Dikerjakan" |
| Status selesai | Badge hijau "Selesai" |
| Terlambat | Badge merah "Terlambat N hari" / "Terlambat" |
| Pengingat H-3 | Badge amber "H-3" |
| Pengingat H-1 | Badge oranye "H-1" |
| Pengingat H0 | Badge merah "Hari ini" |

### 3.2 Tipografi, Spasi, dan Bentuk

- Font: `Inter`/system-ui (fallback Tailwind), heading 24–30 px, judul kartu 14–16 px, isi 14 px, metadata 12 px.
- Skala spasi 4/8 px; jarak antarkartu 16–24 px; padding kartu 16–24 px.
- Radius kartu 12–14 px, tombol dan input 8–10 px.
- Bayangan halus untuk kartu; tidak memakai banyak garis dekoratif.
- Format tanggal Indonesia: `Selasa, 15 Desember 2026`; format waktu `08.00–10.00`; format deadlin `15 Des 2026, 20.00`.

### 3.3 Komponen Kunci

| Komponen | Perilaku |
| :---- | :---- |
| Sidebar | Logo, kelompok navigasi (Utama, Akademik, Kegiatan), menu aktif berwarna primary, Profil & Keluar di bawah |
| Topbar | Judul halaman/breadcrumb, tombol aksi, lonceng pengingat dengan badge jumlah belum dibaca, avatar |
| Stat card | Label singkat, angka besar, keterangan kecil; dapat diklik menuju modul terkait |
| Timeline agenda hari ini | Dikelompokkan per jam, garis warna sesuai jenis, badge jenis, penanda bentrok |
| Badge | Selalu berisi teks; warna mengikuti prioritas/status/jenis |
| Alert | Merah untuk bentrok/terlambat, kuning untuk peringatan yang bisa dilanjutkan, biru untuk informasi |
| Filter bar | Search, select, rentang tanggal, tombol Terapkan dan Reset; nilai filter tetap terlihat |
| Tabel | Header ringkas, baris dapat dipindai, aksi Edit/Hapus di kanan; di ponsel menjadi kartu |
| Form | Label jelas, tanda wajib, bantuan singkat, pesan galat tepat di bawah field, tombol Simpan/Batal |
| Modal konfirmasi | Untuk hapus data; menyebut dampak penghapusan data terkait |
| Empty state | Ikon sederhana, pesan penyebab, tombol aksi utama |
| Toast | Konfirmasi singkat setelah simpan/hapus (mis. "Tugas berhasil disimpan.") |
| Pagination | 10–15 baris per halaman; filter ikut terbawa di query string |

### 3.4 Layout Responsif

- **≥ 1024 px:** sidebar tetap 240 px + konten.
- **768–1023 px:** sidebar menjadi drawer, konten dua kolom.
- **< 768 px:** topbar + bottom navigation lima item (Beranda, Kalender, Tugas, Agenda, Lainnya); tombol tambah cepat; tabel berubah menjadi kartu; form satu kolom.
- Target sentuh minimal 44 × 44 px; tidak ada scroll horizontal pada konten utama.

### 3.5 Aksesibilitas

- Kontras teks minimal setara WCAG AA.
- Semua input memiliki label; galat diumumkan dengan `aria-live`/atribut `aria-invalid`.
- Fokus keyboard terlihat (`focus-visible` ring).
- Ikon pelengkap memakai `aria-hidden`; tombol ikon memiliki label teks/aria-label.
- Warna tidak menjadi satu-satunya pembeda; badge berisi teks.
- Hormati `prefers-reduced-motion` untuk animasi kecil (dropdown, toast).

---

## 4. Peta Halaman

```mermaid
flowchart LR
  ROOT["KampusKu"] --> TAMU["Tamu"]
  ROOT --> USER["Mahasiswa (auth)"]
  TAMU --> HOME["Beranda /"]
  TAMU --> LOGIN["Login /login"]
  TAMU --> REG["Registrasi /register"]
  TAMU --> FORGOT["Lupa sandi /forgot-password"]
  USER --> DASH["Dashboard /dashboard"]
  USER --> CAL["Kalender /calendar"]
  USER --> TASK["Tugas /tasks"]
  USER --> SCHED["Jadwal Kuliah /schedules"]
  USER --> COURSE["Mata Kuliah /courses"]
  USER --> EVENT["Agenda /events"]
  USER --> ORG["Organisasi /organizations"]
  USER --> PROFILE["Profil /profile"]
  TASK --> TASKFORM["Form Tugas /tasks/create · /tasks/{id}/edit"]
  TASK --> TASKDETAIL["Detail Tugas /tasks/{id}"]
  SCHED --> SCHEDFORM["Form Jadwal"]
  COURSE --> COURSEFORM["Form Mata Kuliah"]
  EVENT --> EVENTFORM["Form Agenda"]
  ORG --> ORGFORM["Form Organisasi"]
```

| Halaman | Route | Akses | Fitur |
| :---- | :---- | :---- | :---- |
| Beranda | `GET /` | Tamu | Akuisisi, FAQ singkat, CTA daftar/masuk |
| Login & registrasi | `/login`, `/register` | Tamu | F-01 |
| Lupa & reset sandi | `/forgot-password`, `/reset-password/{token}` | Tamu | F-01 |
| Dashboard | `GET /dashboard` | Auth | F-05, F-08, F-09 |
| Kalender mingguan | `GET /calendar?week=YYYY-MM-DD` | Auth | F-08, F-10, F-11 |
| Tugas | `/tasks` (+ create, show, edit) | Auth | F-04, F-05, F-11, F-12 |
| Jadwal kuliah | `/schedules` (+ create, edit) | Auth | F-03, F-08 |
| Mata kuliah | `/courses` (+ create, edit) | Auth | F-02 |
| Agenda organisasi | `/events` (+ create, edit) | Auth | F-07, F-08 |
| Organisasi | `/organizations` (+ create, edit) | Auth | F-05, F-06 |
| Profil | `GET/PATCH /profile` | Auth | F-01 |
| Pengingat | panel lonceng + kartu dashboard; aksi baca | Auth | F-05 |

Catatan: `show` hanya dipakai untuk tugas. Modul lain cukup index + form create/edit. Daftar lengkap route dapat mengikuti `Route::resource` sesuai kesepakatan tim.

**Aturan navigasi:** setiap modul dijangkau dari sidebar dalam 1 klik; aksi tambah berada di header halaman modul (klik ke-2); simpan mengembalikan pengguna ke daftar dengan toast (klik ke-3 untuk lanjut bekerja).

---

## 5. Alur Pengguna dan Alur Logika

### 5.1 Alur end-to-end

```mermaid
flowchart TD
  A(["Tamu membuka KampusKu"]) --> B["Beranda"]
  B -->|"Daftar"| C["Registrasi"]
  B -->|"Masuk"| D["Login"]
  C --> E["Dashboard"]
  D --> E
  E -->|"Pertama kali / data kosong"| F["Buat Mata Kuliah"]
  F --> G["Buat Jadwal Kuliah"]
  G --> H["Catat Tugas"]
  E --> H
  H --> I["Buat Organisasi"]
  I --> J["Catat Agenda"]
  E --> J
  H --> K["Pantau dashboard"]
  J --> K
  K --> L{"Ada pengingat atau bentrok?"}
  L -->|"Ya"| M["Tindak lanjuti: baca pengingat, ubah waktu, atau tandai tugas selesai"]
  M --> E
  L -->|"Tidak"| E
```

### 5.2 Autentikasi dan sesi (F-01)

```mermaid
flowchart TD
  A(["Tamu"]) --> B{"Login atau daftar?"}
  B -->|"Daftar"| C["Isi nama, email, sandi, konfirmasi sandi"]
  B -->|"Masuk"| D["Isi email dan sandi"]
  C --> E{"Validasi server"}
  D --> E
  E -->|"Gagal"| F["Tampilkan galat per field, isi lama dipertahankan"] --> B
  E -->|"Berhasil"| G["Buat/regenerasi sesi"] --> H["Dashboard"]
  H --> I["Keluar"] --> J["Invalidasi sesi"] --> K["Beranda"]
  B -->|"Lupa sandi"| L["Minta tautan reset"] --> M{"Email terdaftar?"}
  M -->|"Tidak"| N["Tetap tampilkan pesan netral"]
  M -->|"Ya"| O["Kirim tautan berbatas waktu"] --> P["Form sandi baru"] --> D
```

- Password disimpan dengan hash (bcrypt) dan form dilindungi CSRF (bawaan Laravel/Breeze).
- Setelah login/registrasi langsung ke Dashboard; jika data kosong tampilkan panduan singkat tiga langkah (mata kuliah → tugas/jadwal → organisasi/agenda).
- Menu "Profil" untuk mengubah nama, email, dan sandi; "Keluar" selalu tersedia di sidebar/bottom sheet.

### 5.3 Alur CRUD generik (F-02, F-03, F-04, F-06, F-07)

```mermaid
flowchart TD
  A["Menu modul (sidebar)"] --> B["Daftar data + filter"]
  B --> C["Tambah / Edit"]
  C --> D["Form terisi old() / data lama"]
  D --> E["Submit"]
  E --> F{"Validasi Form Request"}
  F -->|"Gagal"| G["Pesan galat per field"] --> D
  F -->|"Lolos"| H["ConflictDetector (modul yang perlu)"]
  H -->|"Ada bentrok"| I["Peringatan + pilihan Ubah waktu / Simpan tetap"]
  I -->|"Ubah waktu"| D
  I -->|"Simpan tetap"| J["Simpan ke basis data"]
  H -->|"Tidak ada bentrok"| J
  J --> K["Redirect ke daftar + flash sukses"]
  K --> B
  B --> L["Hapus"]
  L --> M{"Konfirmasi modal (dampak dijelaskan)"}
  M -->|"Batal"| B
  M -->|"Hapus"| N["destroy + Policy"] --> K
```

Semua aksi tulis memakai Form Request; semua akses data memakai Policy yang memeriksa `user_id`. Nilai filter daftar dippertahankan lewat query string.

### 5.4 Deteksi bentrok (F-08)

```mermaid
flowchart TD
  A["Kegiatan dari tiga modul"] --> B["Normalisasi menjadi interval tanggal + mulai + selesai"]
  B --> C["Bandingkan setiap pasangan kegiatan A dan B"]
  C --> D{"A.mulai < B.selesai DAN B.mulai < A.selesai?"}
  D -->|"Ya"| E["Bentrok: catat dan tandai"]
  D -->|"Tidak"| F["Tidak bentrok (termasuk kegiatan yang hanya bersambung)"]
  E --> G["Dashboard: banner + badge pada item"]
  E --> H["Kalender: outline merah pada blok yang bertumpang tindih"]
  E --> I["Form: peringatan + pilihan Ubah waktu / Simpan tetap"]
```

Normalisasi per modul:

| Sumber | Representasi interval |
| :---- | :---- |
| Jadwal kuliah (berulang) | `day_of_week` + jam, diperluas menjadi tanggal konkret pada rentang tampilan; di formulir dibandingkan dengan kegiatan lain pada hari yang sama |
| Agenda organisasi | `event_date` + `start_time`–`end_time` |
| Tugas | Blok pengerjaan `[deadline_at − est_minutes, deadline_at]` |

- **Kegiatan bersambung tidak bentrok:** `A.selesai == B.mulai` tidak dihitung.
- Pemeriksaan dijalankan saat menyimpan data (untuk peringatan formulir) dan saat merender dashboard/kalender (untuk penanda visual).
- Pengguna bisa tetap menyimpan kegiatan yang bentrok; penanda akan muncul di dashboard/kalender sehingga dapat ditindaklanjuti.

### 5.5 Pengingat deadline (F-05)

```mermaid
flowchart TD
  A["Scheduler Laravel (harian)"] --> B["php artisan reminders:send"]
  B --> C["Ambil tugas milik pengguna yang statusnya bukan selesai"]
  C --> D{"Selisih tanggal deadline dan hari ini"}
  D -->|"3 hari"| E["Level H-3"]
  D -->|"1 hari"| F["Level H-1"]
  D -->|"0 hari"| G["Level H0"]
  D -->|"lainnya"| H["Tidak ada pengingat"]
  E --> I["Simpan reminder bila (task_id, level) belum ada"]
  F --> I
  G --> I
  I --> J["Tampil di kartu Pengingat dan lonceng (belum dibaca)"]
  J --> K["Pengguna membuka lalu menandai dibaca"]
  C --> L{"Sudah lewat deadline dan belum selesai?"}
  L -->|"Ya"| M["Tandai Terlambat (aksesor/flag saat query)"]
```

- Scheduler memanggil command terjadwal; command bersifat idempoten (kombinasi tugas + level unik) agar tidak membuat notifikasi ganda.
- Pengingat hanya berupa notifikasi di dalam aplikasi (bukan push ke ponsel, sesuai ruang lingkup).
- "Terlambat" dihitung dari `deadline_at` dan status tugas, bukan data pengingat.

### 5.6 Penyusunan dashboard (F-09)

```mermaid
flowchart TD
  A["GET /dashboard (user login)"] --> B["Query data milik user dengan eager loading"]
  B --> C["Agenda hari ini: kuliah + agenda + blok tugas"]
  B --> D["Tugas mendekati deadline (aktif, ≤ 7 hari, diurutkan skor prioritas)"]
  B --> E["Agenda 7 hari ke depan"]
  B --> F["Pengingat belum dibaca"]
  B --> G["Statistik penyelesaian tugas"]
  C --> H["ConflictDetector untuk rentang tampilan"]
  D --> H
  E --> H
  H --> I["Kirim view model ke Blade: ringkasan, bentrok, pengingat, statistik"]
  F --> I
  G --> I
  I --> J["Render dashboard"]
```

- Eager loading (`with('course')`, `with('organization')`, dsb.) untuk menghindari N+1.
- Statistik penyelesaian dihitung dari seluruh tugas pengguna: persentase selesai, jumlah per status, dan jumlah terlambat.
- Jumlah bentrok adalah jumlah pasangan kegiatan yang tumpang tindih dalam rentang yang ditampilkan.

### 5.7 Skor prioritas (F-12, opsional)

Urutan "kerjakan dahulu" memakai gabungan bobot prioritas dan sisa waktu. Usulan bobot yang mudah disesuaikan di service:

| Prioritas | Bobot |
| :---- | :---- |
| Tinggi | 3 |
| Sedang | 2 |
| Rendah | 1 |

- `sisa_hari` = jumlah hari menuju deadline (0 untuk hari ini; negatif bila terlambat).
- `urgensi` = `1 + max(0, 7 − sisa_hari)`, dibatasi maksimal 8.
- `skor` = `bobot × urgensi`.
- Urutkan `skor` menurun; bila skor sama, deadline yang lebih dekat didahulukan. Tugas terlambat memakai `urgensi = 8`.

Contoh untuk data dashboard (15 Des 2026):

| Tugas | Prioritas | Sisa | Urgensi | Skor |
| :---- | :---- | :---- | :---- | :---- |
| Laporan Statistika | Tinggi | Terlambat 1 hari | 8 | 24 |
| Review Pull Request #12 | Tinggi | Hari ini | 8 | 24 |
| Membuat ERD Final Project | Tinggi | 2 hari | 6 | 18 |
| Laporan Praktikum Basis Data | Sedang | 1 hari | 7 | 14 |
| Latihan Soal Jaringan | Rendah | 3 hari | 5 | 5 |

Skor sama (24) diurutkan berdasarkan deadline terdekat, sehingga Laporan Statistika tampil lebih dulu.

### 5.8 Filter dan pencarian (F-11)

- **Tugas:** cari pada judul/deskripsi, filter mata kuliah, prioritas, status, dan rentang deadline (`from`–`to`).
- **Agenda:** cari judul/lokasi, filter organisasi, dan rentang tanggal.
- **Kalender:** chip jenis kegiatan (Semua, Kuliah, Tugas, Agenda) dan navigasi minggu.
- Semua filter memakai parameter GET sehingga dapat dibagikan/di-refresh tanpa kehilangan keadaan; tombol Reset mengembalikan daftar penuh.
- Keadaan "tidak ada hasil" dibedakan dari "belum ada data": sertakan tombol Reset filter pada keadaan pertama.

---

## 6. Spesifikasi Layar

Sketsa visual ada di file HTML. Ringkasan isi tiap layar:

| Layar | Tujuan | Isi utama | Aksi utama | Fitur |
| :---- | :---- | :---- | :---- | :---- |
| Beranda | Menjelaskan nilai KampusKu kepada tamu | Hero, tiga fitur utama, CTA daftar/masuk, footer | Daftar, Masuk | — |
| Login / Registrasi | Masuk atau membuat akun | Panel merek, field email/sandi, tautan lupa sandi, tautan ke mode lain | Masuk / Daftar | F-01 |
| Dashboard | Ringkasan harian | Sapaan + tanggal, tombol tambah cepat, banner bentrok, 4 stat card, agenda hari ini, pengingat, tugas mendekati deadline, statistik penyelesaian, agenda 7 hari | Tambah cepat, buka notifikasi, buka modul | F-05, F-08, F-09 |
| Kalender mingguan | Melihat seluruh kegiatan per minggu | Navigasi minggu, chip jenis, legenda, grid 7 hari, banner bentrok, daftar agenda hari terpilih | Pindah minggu, filter jenis, klik blok | F-08, F-10, F-11 |
| Tugas (daftar) | Mengelola dan memprioritaskan tugas | Header + tombol tambah, filter, urutan "Kerjakan dahulu", tabel tugas | Tambah, filter, reset, lihat/edit/hapus | F-04, F-05, F-11, F-12 |
| Form Tugas | Menambah/mengubah tugas | Judul, deskripsi, mata kuliah (opsional), deadline, estimasi menit, prioritas, status, pratinjau blok pengerjaan, peringatan bentrok | Simpan, Batal, Simpan tetap | F-04, F-08 |
| Detail Tugas | Melihat rincian tugas | Judul + badge, deskripsi, metadata, riwayat pengingat | Edit, Tandai selesai, Hapus | F-04, F-05 |
| Mata Kuliah | Master data acuan | Tabel kode, nama, SKS, dosen, jumlah pemakaian, aksi | Tambah, edit, hapus | F-02 |
| Form Mata Kuliah | Menambah/mengubah mata kuliah | Kode, nama, SKS, dosen, pilihan warna | Simpan, Batal | F-02 |
| Jadwal Kuliah | Mengelola jadwal mingguan | Filter semester/hari, tabel hari, jam, mata kuliah, ruang, semester | Tambah, edit, hapus | F-03 |
| Form Jadwal | Menambah/mengubah jadwal | Mata kuliah, hari, jam mulai/selesai, ruang, semester, peringatan bentrok | Simpan, Batal, Simpan tetap | F-03, F-08 |
| Organisasi | Master organisasi yang diikuti | Kartu organisasi (warna, nama, jabatan, jumlah agenda) | Tambah, edit, hapus, lihat agenda | F-06 |
| Form Organisasi | Menambah/mengubah organisasi | Nama, jabatan, warna label | Simpan, Batal | F-06 |
| Agenda | Mengelola kegiatan organisasi | Filter cari/organisasi/tanggal, tabel agenda dengan penanda bentrok | Tambah, edit, hapus | F-07, F-08, F-11 |
| Form Agenda | Menambah/mengubah agenda | Judul, organisasi, tanggal, jam, lokasi, catatan, peringatan bentrok | Simpan, Batal, Simpan tetap | F-07, F-08 |
| Profil | Mengelola akun | Nama, email, ubah sandi, tombol keluar | Simpan, Ubah sandi, Keluar | F-01 |
| Pengingat | Melihat notifikasi deadline | Panel lonceng: daftar H-3/H-1/H0, status belum dibaca, tautan ke tugas | Buka tugas, tandai dibaca | F-05 |

---

## 7. Spesifikasi Field dan Validasi

Tanda `*` = wajib.

### 7.1 Mata kuliah

| Field | Aturan | Catatan |
| :---- | :---- | :---- |
| kode* | string, maks. 20, unik per pengguna | dinormalisasi huruf besar |
| nama* | string, maks. 100 | — |
| sks* | bilangan bulat 1–6 | — |
| dosen* | string, maks. 100 | nama dosen pengampu |
| warna* | salah satu dari enam palet | dipakai sebagai label |

### 7.2 Jadwal kuliah

| Field | Aturan | Catatan |
| :---- | :---- | :---- |
| mata_kuliah* | harus milik pengguna | relasi `course_id` |
| hari* | Senin–Minggu | disimpan sebagai `day_of_week` |
| jam_mulai*, jam_selesai* | format jam valid; mulai < selesai | jadwal yang bersambung (selesai == mulai berikutnya) diperbolehkan |
| ruang* | string, maks. 50 | — |
| semester* | string, maks. 20 | mis. Ganjil 2026/2027 |

Pemeriksaan bentrok dijalankan pada hari yang sama; hasilnya peringatan, bukan penghalang simpan.

### 7.3 Tugas

| Field | Aturan | Catatan |
| :---- | :---- | :---- |
| judul* | string, maks. 150 | — |
| deskripsi | teks bebas, opsional | jangan tampilkan sebagai HTML mentah |
| mata_kuliah | opsional; harus milik pengguna | `course_id = null` berarti "Tanpa mata kuliah" |
| deadline* | tanggal + jam valid | tampil format Indonesia |
| estimasi_menit* | bilangan bulat ≥ 1 | menjadi panjang blok pengerjaan |
| prioritas* | rendah / sedang / tinggi | default sedang |
| status* | belum / dikerjakan / selesai | default belum |
| completed_at | diatur sistem | diisi saat status menjadi selesai, dikosongkan bila dibatalkan |

Blok pengerjaan: `[deadline_at − est_minutes, deadline_at]`.

### 7.4 Organisasi

| Field | Aturan | Catatan |
| :---- | :---- | :---- |
| nama* | string, maks. 100 | — |
| jabatan* | string, maks. 50 | mis. Ketua, Sekretaris, Anggota |
| warna* | salah satu dari enam palet | — |

### 7.5 Agenda organisasi

| Field | Aturan | Catatan |
| :---- | :---- | :---- |
| judul* | string, maks. 150 | — |
| organisasi* | harus milik pengguna | `organization_id` |
| tanggal* | tanggal valid | `event_date` |
| jam_mulai*, jam_selesai* | mulai < selesai | — |
| lokasi | string, maks. 100, opsional | mis. Ruang Diskusi 2 / Google Meet |
| catatan | teks bebas, opsional | — |

### 7.6 Pengguna

| Field | Aturan |
| :---- | :---- |
| nama* | string, maks. 100 |
| email* | email valid, unik |
| sandi* | minimal 8 karakter, dikonfirmasi; di-hash |
| ubah sandi | sandi saat ini harus benar, sandi baru dikonfirmasi |

### 7.7 Pengingat (sistem)

Tidak dibuat lewat CRUD. Setiap tugas aktif dapat memiliki pengingat level H-3, H-1, dan H0; pasangan `(task_id, level)` unik; `is_read` diubah melalui aksi "tandai dibaca".

### 7.8 Perilaku hapus (usulan untuk disepakati)

| Aksi | Dampak usulan |
| :---- | :---- |
| Hapus tugas | Pengingat tugas terkait ikut terhapus |
| Hapus mata kuliah | Jadwal kuliah terkait ikut terhapus; tugas terkait tetap ada dengan `course_id = null` |
| Hapus organisasi | Agenda terkait ikut terhapus |
| Modal konfirmasi | Menyebutkan dampak di atas dan meminta konfirmasi eksplisit |

Sesuaikan dengan strategi foreign key saat migrasi final (`cascadeOnDelete`/`nullOnDelete`/`restrictOnDelete`).

---

## 8. Keadaan Khusus dan Mikrointeraksi

- **Data kosong:** "Belum ada mata kuliah. Tambahkan mata kuliah agar jadwal dan tugas dapat dikaitkan." + tombol Tambah.
- **Filter tanpa hasil:** "Tidak ada tugas yang cocok dengan filter." + tombol Reset, berbeda dari keadaan belum ada data.
- **Form gagal validasi:** tetap di halaman, nilai lama dipertahankan, scroll ke field pertama yang galat.
- **Bentrok:** alert di atas area form setelah submit server-side; tombol "Perbaiki waktu" mengembalikan fokus ke field jam, "Simpan tetap" menyimpan dan menandai kegiatan.
- **Simpan berhasil:** redirect ke daftar + toast hijau singkat.
- **Hapus:** modal konfirmasi; tombol Hapus berwarna merah; setelah berhasil muncul toast.
- **Memuat/menyimpan:** tombol submit dinonaktifkan dan menampilkan teks "Menyimpan…" untuk mencegah klik ganda.
- **Format waktu:** zona waktu aplikasi Asia/Jakarta; label relatif ("Hari ini", "Besok", "2 hari lagi", "Terlambat 1 hari") dihitung dari waktu sekarang.
- **Data pengguna lain:** permintaan langsung ke data yang bukan milik pengguna menghasilkan 403; tautan/aksi tidak dirender.

---

## 9. Keterkaitan Fitur dengan Layar

| Fitur | Implementasi di desain |
| :---- | :---- |
| F-01 Autentikasi | Login, registrasi, lupa/reset sandi, profil, logout; Breeze + CSRF + hash |
| F-02 Manajemen Mata Kuliah | Daftar + form mata kuliah |
| F-03 Jadwal Kuliah | Daftar + form jadwal; tampil di dashboard dan kalender |
| F-04 Manajemen Tugas | Daftar, detail, form tugas |
| F-05 Pengingat Deadline | Command terjadwal, panel lonceng, kartu dashboard, badge level, badge terlambat |
| F-06 Manajemen Organisasi | Daftar kartu + form organisasi |
| F-07 Agenda Organisasi | Daftar + form agenda; tampil di dashboard dan kalender |
| F-08 Deteksi Bentrok | ConflictDetector; banner dashboard, outline kalender, peringatan form, badge |
| F-09 Dashboard Terpadu | Halaman dashboard dengan stat card, timeline, pengingat, statistik, agenda 7 hari |
| F-10 Kalender Mingguan | Halaman kalender: grid 7 hari, navigasi minggu, legenda warna |
| F-11 Filter dan Pencarian | Filter tugas, filter agenda, chip jenis di kalender, search |
| F-12 Skor Prioritas | Urutan "Kerjakan dahulu" pada daftar tugas dan kartu dashboard |

---

## 10. Keputusan Desain dan Asumsi

1. **Blok pengerjaan tugas** didefinisikan sebagai `[deadline_at − est_minutes, deadline_at]` karena skema tidak menyimpan jam mulai tugas secara terpisah. Perlu disepakati tim agar sama dengan implementasi `ConflictDetector`.
2. **Peringatan bentrok tidak memblokir penyimpanan.** Pengguna harus mengonfirmasi "Simpan tetap"; kegiatan tetap ditandai di dashboard/kalender. Bila tim ingin memblokir, cukup ubah respons ConflictDetector di Form Request.
3. **Jadwal kuliah bersifat berulang mingguan.** Pada kalender/dashboard, jadwal diperluas ke tanggal konkret dalam rentang tampilan. Pada formulir, jadwal dibandingkan pada `day_of_week` yang sama.
4. **Pengingat dibuat oleh command harian** dan disimpan pada tabel `reminders` dengan kombinasi unik tugas + level; notifikasi hanya di dalam aplikasi.
5. **Skor prioritas adalah usulan rumus** (bagian 5.7). F-12 berprioritas rendah, sehingga rumus dapat disesuaikan tanpa memengaruhi fitur wajib.
6. **Warna jenis kegiatan** (biru/hijau/amber) berbeda dari **warna label** mata kuliah/organisasi (pilihan pengguna). Ini menjaga legenda kalender tetap konsisten.
7. **Perilaku hapus** pada bagian 7.8 adalah usulan; harus diselaraskan dengan migrasi dan Form Request final.
8. **Di luar cakupan desain:** notifikasi push, integrasi Google Calendar, sinkronisasi sistem akademik, dan kolaborasi berbagi agenda antar pengguna.

---

## 11. Rencana Implementasi (Pemetaan Laravel)

| Area | Berkas yang disarankan |
| :---- | :---- |
| Layout & navigasi | `resources/views/layouts/app.blade.php`, partial sidebar/topbar/lonceng |
| Dashboard | `DashboardController@index`, view `dashboard/index.blade.php` |
| Kalender | `CalendarController@index`, view `calendar/index.blade.php` |
| Modul CRUD | `CourseController`, `ClassScheduleController`, `TaskController`, `OrganizationController`, `EventController` + view masing-masing |
| Validasi | Form Request per modul |
| Otorisasi | Policy per model (Course, ClassSchedule, Task, Organization, Event) |
| Bentrok | `app/Services/ConflictDetector.php` (normalize + overlaps) + unit test |
| Prioritas | Service penilai prioritas (bila F-12 dikerjakan) + feature test |
| Pengingat | `app/Console/Commands/SendDeadlineReminders.php`, tabel `reminders`, scheduler di `routes/console.php`/`bootstrap/app.php` |
| Pengujian | Unit test ConflictDetector (bentrok, bersambung, beda hari); feature test Policy, filter, pengingat |

---

## 12. Langkah Berikutnya

1. Review dokumen ini bersama ketiga anggota; putuskan butir-butir pada bagian 10.
2. Validasi sketsa dengan alur implementasi yang sedang berjalan (layout, Breeze, modul tugas).
3. Implementasikan desain per milestone: layout & auth → CRUD inti → conflict + reminder → dashboard + kalender → pengujian.
4. Perbarui file ini dan file HTML bila ada keputusan desain yang berubah.
