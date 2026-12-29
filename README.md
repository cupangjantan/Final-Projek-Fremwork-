# KampusKu

Aplikasi web yang menyatukan jadwal kuliah, tugas, dan agenda organisasi dalam satu dashboard, dengan pengingat deadline dan penanda jadwal yang bentrok.

Proyek akhir mata kuliah Pemrograman Web Berbasis Framework (PWBF), dibuat dengan Laravel 13.

## Fitur

| Modul | Keterangan |
|---|---|
| Autentikasi | Daftar, login, logout, reset password, dan profil (Laravel Breeze) |
| Mata Kuliah | CRUD mata kuliah: kode, nama, SKS, dosen, warna |
| Jadwal Kuliah | CRUD jadwal mingguan: hari, jam mulai, jam selesai, ruangan |
| Tugas | CRUD tugas dengan deadline, prioritas, status, estimasi pengerjaan, dan mata kuliah terkait. Mendukung pencarian dan filter |
| Pengingat | Pengingat otomatis H-3, H-1, dan hari-H untuk tugas yang belum selesai |
| Organisasi dan Agenda | CRUD organisasi dan agenda kegiatan (tanggal, jam, lokasi) |
| Dashboard | Jadwal 7 hari ke depan (kuliah dan agenda), tugas mendekati deadline, dan pengingat |
| Deteksi bentrok | Kuliah atau agenda yang jamnya tumpang tindih ditandai merah beserta nama kegiatan yang bentrok |

Setiap pengguna hanya dapat melihat dan mengubah datanya sendiri (dijaga dengan Policy dan validasi kepemilikan).

## Teknologi

- PHP 8.3+, Laravel 13
- MySQL (SQLite dipakai untuk pengujian otomatis)
- Blade, Tailwind CSS, Vite
- Pengujian: PHPUnit

## Instalasi

Prasyarat: PHP 8.3+, Composer, Node.js, dan MySQL (misalnya lewat Laragon).

```bash
git clone https://github.com/cupangjantan/Final-Projek-Fremwork-.git
cd Final-Projek-Fremwork-

composer install
npm install
npm run build

copy .env.example .env        # Linux/macOS: cp .env.example .env
php artisan key:generate
```

Buat database kosong (misalnya `kampusku`), lalu atur bagian database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kampusku
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan server:

```bash
php artisan migrate
php artisan serve
```

Buka http://127.0.0.1:8000, lalu daftar akun lewat tombol **Register**.

## Pengingat deadline

Pengingat dibuat oleh perintah:

```bash
php artisan reminders:send
```

Perintah ini dijadwalkan berjalan otomatis setiap hari. Selama pengembangan atau demo, jalankan penjadwal di jendela terminal terpisah:

```bash
php artisan schedule:work
```

Di server produksi, cukup tambahkan satu baris cron:

```
* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1
```

## Pengujian

```bash
php artisan test
```

## Struktur singkat

```
app/Http/Controllers   Controller tiap modul
app/Http/Requests      Validasi form
app/Models             Model Eloquent
app/Policies           Aturan kepemilikan data
app/Services           ConflictDetector (logika deteksi bentrok)
app/Console/Commands   reminders:send
resources/views        Tampilan Blade
tests                  Pengujian Feature dan Unit
docs                   Sketsa desain dan alur aplikasi
```

## Alur kerja Git

- `main`: versi stabil
- `develop`: integrasi
- `feature/*`: pengerjaan fitur, digabungkan lewat merge

## Tim

Dikerjakan oleh kelompok PWBF yang beranggotakan:
1. Galeh Akbar Amando (L200240267)
2. Galih Arteleri Widhianto (L200240280)
3. Yahya Hafid Aslam (L200240281)