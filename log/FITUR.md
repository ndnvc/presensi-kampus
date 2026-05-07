# Daftar Fitur — Presensi Sekolah v1

---

## Autentikasi

- [x] Login dengan email & password
- [x] Role-based access: **Admin** dan **Guru**
- [x] Middleware proteksi per role (admin/guru tidak bisa akses halaman satu sama lain)
- [x] Toggle show/hide password di form login
- [x] Loading state pada tombol submit (global, semua form)

---

## Admin

### Dashboard
- [x] Statistik total: siswa, guru, kelas, admin
- [x] Daftar absensi terbaru hari ini

### Tahun Ajaran
- [x] Tambah, edit, hapus tahun ajaran
- [x] Mendukung 2 semester per tahun ajaran: Ganjil & Genap
- [x] Rentang tanggal per semester (tanggal mulai & selesai)

### Hari Libur
- [x] Tambah, edit, hapus hari libur
- [x] Sabtu & Minggu otomatis dilewati (tidak perlu diinput)
- [x] Hari libur yang diinput akan dilewati oleh sistem absensi otomatis

### Wali Kelas (Guru)
- [x] Tambah, edit, hapus data wali kelas
- [x] Setiap wali kelas terhubung ke akun user (guru)
- [x] Data: NIP, nama, jenis kelamin, tempat/tanggal lahir, alamat

### Kelas
- [x] Tambah, edit, hapus kelas
- [x] Setiap kelas terhubung ke tahun ajaran dan wali kelas
- [x] Satu kelas berlaku untuk satu tahun ajaran (bukan per semester)

### Siswa
- [x] Tambah, edit, hapus siswa
- [x] Data: NIS, nama, kelas, tempat/tanggal lahir, jenis kelamin, alamat, nama orang tua, nomor HP orang tua, foto
- [x] Import siswa massal via file Excel
- [x] Export data siswa ke Excel (semua kelas atau per kelas)
- [x] Generate QR Code per siswa (download PNG)
- [x] Cetak Kartu Pelajar per siswa (download PDF)
- [x] Filter siswa per kelas

### Kehadiran
- [x] Lihat catatan kehadiran per kelas
- [x] Detail kehadiran per tanggal (daftar siswa beserta statusnya)
- [x] Rekap absensi per kelas per semester
- [x] Export rekap absensi ke **PDF**
- [x] Export rekap absensi ke **Excel**

### Pengaturan Sekolah
- [x] Nama sekolah, logo, alamat
- [x] Jam masuk & jam pulang (digunakan sebagai acuan Tepat Waktu / Terlambat)
- [x] Nama kepala sekolah (tampil di export PDF)

---

## Guru

### Dashboard
- [x] Ringkasan kelas yang dipegang
- [x] Scanner QR Code langsung dari dashboard

### Absensi
- [x] Absensi via scan QR Code (kamera)
- [x] Absensi manual per siswa (pilih status dari dropdown)
- [x] Status absensi: **Hadir**, **Sakit**, **Izin**, **Alfa**
- [x] Keterangan otomatis: **Tepat Waktu** atau **Terlambat** (berdasarkan jam masuk di pengaturan)
- [x] Update jam pulang saat siswa scan QR di jam pulang
- [x] Ubah status absensi yang sudah ada (misal dari Hadir ke Sakit)
- [x] Notifikasi WhatsApp otomatis ke orang tua saat siswa absen
- [x] Tampil banner **Hari Libur** + tombol dinonaktifkan jika hari ini adalah hari libur

### Catatan Kehadiran
- [x] Lihat catatan kehadiran kelas yang dipegang
- [x] Detail kehadiran per tanggal

### Rekap Absensi
- [x] Rekap per kelas per semester
- [x] Export rekap ke **Excel**

---

## Sistem Otomatis

### Alpha Otomatis
- [x] Scheduler berjalan setiap hari jam **16:00**
- [x] Siswa yang tidak ada catatan absensi di hari tersebut otomatis dicatat **Alfa**
- [x] Lewati hari Sabtu & Minggu secara otomatis
- [x] Lewati tanggal yang terdaftar di tabel hari libur
- [x] Alfa otomatis tetap bisa diubah oleh guru (Hadir/Sakit/Izin)
- [x] Dapat dijalankan manual via Artisan: `php artisan absensi:isi-alpha`
- [x] Mendukung tanggal spesifik: `php artisan absensi:isi-alpha --tanggal=2026-03-28`

### Notifikasi WhatsApp
- [x] Kirim pesan ke nomor orang tua saat siswa absen masuk
- [x] Pesan berbeda untuk: Tepat Waktu, Terlambat, dan Pulang

---

## UI & UX

- [x] Responsive — mobile friendly
- [x] Sidebar sticky (tetap terlihat saat scroll)
- [x] Sidebar mobile: drawer dari kiri dengan backdrop & tombol tutup
- [x] Topbar mobile dengan tombol hamburger
- [x] Semua tabel: `nowrap` + scroll horizontal
- [x] Empty state di semua tabel ("Tidak ada data")
- [x] SweetAlert2 untuk notifikasi hasil scan QR
- [x] Loading button saat form disubmit (global)
- [x] Input jam menggunakan `type="time"` (native time picker di mobile)
- [x] Header halaman responsive (stack vertikal di mobile)

---

## Keamanan

- [x] Middleware auth pada semua route yang memerlukan login
- [x] Guru hanya bisa akses kelas miliknya sendiri (`abort 403` jika bukan kelasnya)
- [x] Route absensi dilindungi middleware role
- [x] Konfigurasi WhatsApp API menggunakan `config()` bukan `env()` langsung di kode

---

## Performa

- [x] Eager loading untuk menghindari N+1 query
- [x] Query rekap menggunakan `GROUP BY` (satu query, bukan loop)
- [x] Batch insert pada seeder (500 record per batch)
- [x] Asset frontend menggunakan Vite

---

## Stack Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 11 |
| Frontend | Bootstrap 5, Blade |
| Asset Build | Vite |
| Database | MySQL |
| QR Scanner | html5-qrcode |
| Export PDF | DomPDF (barryvdh) |
| Export Excel | Maatwebsite Excel |
| Notifikasi | SweetAlert2 |
| Icon | Boxicons |
| WhatsApp | WhatsApp API (custom) |
