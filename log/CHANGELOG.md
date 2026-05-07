# Changelog — Presensi Sekolah v1

Semua pembaruan dan perbaikan project ini dicatat di sini secara kronologis.

---

## [2026-03-29] — Penyamaan Halaman Absensi & Dashboard

### Pembaruan
- **SweetAlert2 di halaman absensi** — Notifikasi hasil scan QR di halaman absensi guru kini menggunakan SweetAlert2 (timer 1500ms) menggantikan `alert()` native, sama seperti dashboard
- **Timer dashboard diselaraskan** — Timer SweetAlert di `dashboard-scanner` disesuaikan dari 2000ms menjadi 1500ms agar konsisten
- **Cek jam masuk/pulang di `storeManual`** — Absensi manual kini menyimpan `keterangan` (`Tepat Waktu` / `Terlambat`) berdasarkan `jam_masuk` dari pengaturan, sama seperti `storeQr`
- **Notifikasi WhatsApp di `storeManual`** — Setiap absensi manual baru (bukan update status) mengirim notifikasi WA ke orang tua siswa via `WhatsappService`

---

## [2026-03-29] — UX & Code Quality (Item 8–14)
**Commit:** `33713e4`

### Perbaikan
- **Input waktu** — `jam_masuk` dan `jam_pulang` di halaman Pengaturan diganti dari `type="text"` ke `type="time"`, sehingga mobile menampilkan time picker native
- **Empty state** — Semua tabel kini menampilkan pesan "Tidak ada data" saat kosong menggunakan `@forelse/@empty` (siswa, kehadiran, kelas, tahun ajaran, wali kelas, absensi)
- **Feedback kamera ditolak** — Halaman absensi guru tidak lagi menampilkan `alert()` saat kamera ditolak; diganti dengan pesan visual di dalam card
- **Logic absensi dipindah ke controller** — `AbsensiController::show()` sekarang eager load absensi hari ini, sehingga view tidak perlu filter ulang collection; `@if` bertingkat diganti `@switch` dan null-safe operator (`?->`)
- **WhatsApp Service** — Logika pengiriman WA diekstrak ke `App\Services\WhatsappService`, di-inject via constructor dependency injection
- **`env()` → `config()`** — `env('WA_API_TOKEN')` diganti dengan `config('services.whatsapp.token')`; konfigurasi ditambahkan ke `config/services.php`

---

## [2026-03-29] — Sidebar Mobile Rata Kiri
**Commit:** `a5bc5ef`

### Perbaikan
- Tombol menu di sidebar tidak lagi rata tengah di mobile — override `justify-content: center` dari `.btn` agar `.sidebar-btn` tetap rata kiri (`flex-start`)

---

## [2026-03-29] — Header Tombol Responsive
**Commit:** `ff444df`

### Perbaikan
- Header semua halaman (judul + tombol) sekarang stack vertikal di mobile menggunakan `flex-column flex-sm-row`
- Tombol-tombol header (Tambah, Import, Filter, dll) dapat wrap ke baris berikutnya jika tidak muat dengan `flex-wrap`

---

## [2026-03-29] — Tabel No-Wrap
**Commit:** `da7e623`

### Perbaikan
- Semua teks di `th` dan `td` tidak lagi wrap ke bawah; `table-responsive` menangani scroll horizontal

---

## [2026-03-29] — Keamanan, Performa N+1, Tabel Responsive
**Commit:** `1d2193e`

### Keamanan
- `absensi/storeManual` dipindah ke dalam middleware `auth + isGuru`
- `absensi/storeQr` ditambahkan middleware `auth`
- `AbsensiController::show()` menambahkan pengecekan otorisasi kelas — guru hanya bisa akses kelas yang dia pegang (`abort(403)` jika bukan kelasnya)

### Bug Fix
- Perbaiki *unreachable code* di `storeQr`: `return redirect()` memblokir `update jam_pulang` dan response JSON
- Perbaiki urutan logika: pengecekan "sudah absen" dipindah ke sebelum `Absensi::create()` untuk mencegah duplikat record
- Tambah pengecekan siswa tidak ditemukan di `storeQr`
- Perbaiki typo `"/n/n"` → `"\n\n"` di pesan WhatsApp

### Performa
- Ganti Collection lazy load (`$siswa->absensi->where(...)`) ke Query Builder (`$siswa->absensi()->where(...)`) di `storeQr` dan `storeManual`
- Tambah eager loading `tahunAjaran` di `RekapKehadiranController::kehadiran()`
- Ganti N+1 loop (4 query per siswa) di `exportPDF` dengan satu query teragregasi `GROUP BY status`

### Tabel Responsive
- Tambah `flex-wrap` pada semua action button container di tabel (siswa, kehadiran, kelas, wali kelas, rekap, dll)

---

## [2026-03-29] — Migrasi Asset ke Vite
**Commit:** `7897b32`

### Perubahan
- `admin.blade.php` diganti dari hardcoded `<link>` dan `<script>` asset ke `@vite(...)`, link lama di-comment

---

## [2026-03-29] — Mobile Friendly: Major & Moderate
**Commit:** `a238b6a`

### Perbaikan
- **Font** — Base font dinaikkan dari `0.9rem` ke `1rem` untuk keterbacaan di mobile
- **Tombol** — Min-height `44px` di mobile sesuai standar touch target Apple/Google
- **Breakpoint 576px** — Tambah media query untuk HP kecil: card lebih compact, icon mengecil
- **`main` height** — Diubah dari `height: 100vh` ke `min-height: 100vh` agar konten tidak terpotong di iOS Safari
- **Heading** — `h1`/`h2` otomatis mengecil di mobile
- **Card grid dashboard** — Tambah `row-cols-1` agar 1 kolom di HP sangat kecil
- **Scanner layout** — `col-lg-5/7` diubah ke `col-12 col-md-6 col-lg-5/7` agar tablet tidak langsung stack
- **Tombol Masuk/Pulang** — Stack vertikal (`flex-column`) di mobile, berdampingan (`flex-sm-row`) mulai sm ke atas

---

## [2026-03-29] — Mobile Friendly: Critical Fixes
**Commit:** `1917d95`

### Perbaikan
- **Halaman Login** — Gambar disembunyikan di mobile (`d-none d-md-block`), form menjadi full-width (`col-12`), row pakai `min-vh-100`, hapus `overflow-x: hidden` dan `g-5` yang bermasalah
- **Sidebar Mobile** — Topbar sticky muncul di mobile dengan tombol hamburger; sidebar menjadi fixed drawer dari kiri dengan animasi CSS transition (`left: -100%` → `left: 0`); backdrop gelap + klik backdrop untuk menutup; tombol X di dalam sidebar; `body overflow: hidden` saat sidebar terbuka
- **QR Scanner** — Ukuran `qrbox` sekarang dihitung dari lebar container: `Math.min(containerWidth - 24, 250)` agar responsif di layar kecil

---

## [2026-03-29] — Ganti Library Kamera Scanner Dashboard
**Commit:** `649d297`

### Perubahan
- Komponen `dashboard-scanner.blade.php` diganti menggunakan library `html5-qrcode` (CDN unpkg)
- Mendukung scan otomatis via kamera dan input manual barcode/NIS

---

## [2026-03-29] — Initial Commit
**Commit:** `0f1bb31`

### Inisialisasi
- Setup project Laravel 11 dengan nama `presensi-sekolah/v1`
- Fitur: manajemen siswa, kelas, wali kelas, tahun ajaran, absensi QR, rekap kehadiran, ekspor PDF/Excel, kartu pelajar
- Stack: Laravel 11, Bootstrap 5, Vite, html5-qrcode, DomPDF, Maatwebsite Excel
