# Sisa Perubahan Views

## 1. components/sidebar.blade.php

| Baris         | Lama                                   | Baru                                                          |
| ------------- | -------------------------------------- | ------------------------------------------------------------- |
| 7, 12, 30, 35 | `$pengaturanApp->nama_sekolah`         | `$pengaturanApp->nama_kampus ?? $pengaturanApp->nama_sekolah` |
| 109–110       | `route('siswa.index')`, `admin/siswa*` | `route('mahasiswa.index')`, `admin/mahasiswa*`                |
| 116           | teks "Siswa"                           | "Mahasiswa"                                                   |
| 175           | `role == 'guru'`                       | `role == 'dosen'`                                             |
| 179           | `route('dosen.dashboard')`             | `route('dosen.dashboard')` (setelah route diupdate)           |

---

## 2. layouts/admin.blade.php

| Baris | Lama                           | Baru                                                          |
| ----- | ------------------------------ | ------------------------------------------------------------- |
| 22    | `$pengaturanApp->nama_sekolah` | `$pengaturanApp->nama_kampus ?? $pengaturanApp->nama_sekolah` |

---

## 3. pages/admin/home.blade.php

| Baris   | Lama                              | Baru                                             |
| ------- | --------------------------------- | ------------------------------------------------ |
| 77      | `route('wali-kelas.index')`       | `route('dosen.index')`                           |
| 96, 115 | `route('siswa.index')`            | `route('mahasiswa.index')`                       |
| 269     | `$item->siswa->nama`              | `$item->mahasiswa->nama`                         |
| 271     | `$item->siswa->kelas->nama_kelas` | `$item->mahasiswa->mataKuliah->nama_mata_kuliah` |
| 302     | teks "Total Siswa" (th)           | "Total Mahasiswa"                                |

---

## 4. pages/admin/pengaturan.blade.php

| Baris | Lama                            | Baru                               |
| ----- | ------------------------------- | ---------------------------------- |
| 20–24 | label/name/id `nama_sekolah`    | `nama_kampus`, label "Nama Kampus" |
| 80–84 | label/name/id `kepala_sekolah`  | `pimpinan`, label "Pimpinan"       |
| 108   | "notifikasi ke orang tua siswa" | "notifikasi ke mahasiswa"          |
| 151   | hidden input `nama_sekolah`     | `nama_kampus`                      |
| 155   | hidden input `kepala_sekolah`   | `pimpinan`                         |

> **Catatan:** Perubahan ini harus dilakukan **bersamaan** dengan migration yang menambah kolom `nama_kampus` dan `pimpinan` di tabel pengaturans.

---

## 5. pages/admin/alpha-otomatis.blade.php

| Baris          | Lama         | Baru        |
| -------------- | ------------ | ----------- |
| 31, 33, 74, 78 | teks "siswa" | "mahasiswa" |

---

## 6. pages/admin/kehadiran/index.blade.php

| Baris | Lama                               | Baru                                       |
| ----- | ---------------------------------- | ------------------------------------------ |
| 16    | th "Jumlah Siswa"                  | "Jumlah Mahasiswa"                         |
| 27    | `$item->siswa->count() . ' Siswa'` | `$item->mahasiswa->count() . ' Mahasiswa'` |

---

## 7. pages/admin/kehadiran/show.blade.php

| Baris | Lama                     | Baru                                                             |
| ----- | ------------------------ | ---------------------------------------------------------------- |
| 18    | th "Total Siswa"         | "Total Mahasiswa"                                                |
| 30    | `$kelas->siswa->count()` | `$mataKuliah->mahasiswa->count()` (cek variabel dari controller) |

---

## 8. pages/admin/kehadiran/detail.blade.php

| Baris | Lama                          | Baru                              |
| ----- | ----------------------------- | --------------------------------- |
| 60    | th "NIS"                      | "NIM"                             |
| 61    | th "Nama Siswa"               | "Nama Mahasiswa"                  |
| 72    | `$item->siswa->nis`           | `$item->mahasiswa->nim`           |
| 73    | `$item->siswa->nama`          | `$item->mahasiswa->nama`          |
| 74    | `$item->siswa->jenis_kelamin` | `$item->mahasiswa->jenis_kelamin` |

---

## 9. pages/admin/rekap/show.blade.php

| Baris     | Lama                           | Baru                               |
| --------- | ------------------------------ | ---------------------------------- |
| 35        | th "NIS"                       | "NIM"                              |
| 36        | th "Nama Siswa"                | "Nama Mahasiswa"                   |
| 45, 65–68 | `$statsPerSiswa` (semua)       | `$statsPerMahasiswa`               |
| 48        | `$row['siswa']->nis`           | `$row['mahasiswa']->nim`           |
| 49        | `$row['siswa']->nama`          | `$row['mahasiswa']->nama`          |
| 50        | `$row['siswa']->jenis_kelamin` | `$row['mahasiswa']->jenis_kelamin` |

---

## 10. pages/admin/kelas/index.blade.php

| Baris | Lama                               | Baru                                       |
| ----- | ---------------------------------- | ------------------------------------------ |
| 28    | th "Jumlah Siswa"                  | "Jumlah Mahasiswa"                         |
| 39    | `$item->siswa->count() . ' Siswa'` | `$item->mahasiswa->count() . ' Mahasiswa'` |

---

## 11. pages/admin/kelas/create.blade.php

| Baris | Lama                                      | Baru                            |
| ----- | ----------------------------------------- | ------------------------------- |
| 29    | label "Wali Kelas"                        | "Dosen Pengampu"                |
| 30    | `name="wali_kelas_id"`, `id="wali_kelas"` | `name="dosen_id"`, `id="dosen"` |
| 32–33 | `$wali_kelas` (loop), `$walas->id`        | `$dosen` (loop), `$dosen->id`   |
| 38    | `@error('wali_kelas_id')`                 | `@error('dosen_id')`            |

> **Catatan:** Sesuaikan juga variabel yang dikirim dari `KelasController`.

---

## 12. pages/admin/kelas/edit.blade.php

Sama dengan `create.blade.php` di atas, semua `wali_kelas_id` → `dosen_id` dan `$wali_kelas` → `$dosen`.

---

## 13. export/rekap.blade.php

| Baris | Lama                           | Baru                               |
| ----- | ------------------------------ | ---------------------------------- |
| 87    | th "NIS"                       | "NIM"                              |
| 88    | th "Nama Siswa"                | "Nama Mahasiswa"                   |
| 97    | `$statsPerSiswa`               | `$statsPerMahasiswa`               |
| 100   | `$row['siswa']->nis`           | `$row['mahasiswa']->nim`           |
| 101   | `$row['siswa']->nama`          | `$row['mahasiswa']->nama`          |
| 102   | `$row['siswa']->jenis_kelamin` | `$row['mahasiswa']->jenis_kelamin` |

---

## 14. pages/scanner.blade.php

| Baris   | Lama                                               | Baru                                                    |
| ------- | -------------------------------------------------- | ------------------------------------------------------- |
| 7, 25   | `$pengaturan->nama_sekolah`                        | `$pengaturan->nama_kampus ?? $pengaturan->nama_sekolah` |
| 83      | placeholder "Ketik NIS..."                         | "Ketik NIM..."                                          |
| 108     | `$item->siswa->nama`, "Siswa tidak ditemukan"      | `$item->mahasiswa->nama`, "Mahasiswa tidak ditemukan"   |
| 110–112 | `$item->siswa->nis`, `$item->siswa->kelas`         | `$item->mahasiswa->nim`, `$item->mahasiswa->mataKuliah` |
| 190–215 | semua teks "Siswa...", key `siswa tidak terdaftar` | "Mahasiswa...", key `Mahasiswa tidak terdaftar`         |
| 233     | `siswa_id: content`                                | `nim: content`                                          |
| 342–343 | `item.siswa_nama`, `item.siswa_nis`                | `item.mahasiswa_nama`, `item.mahasiswa_nim`             |

---

## 15. components/dashboard-scanner.blade.php

| Baris   | Lama                                               | Baru                                            |
| ------- | -------------------------------------------------- | ----------------------------------------------- |
| 54      | placeholder "Ketik NIS..."                         | "Ketik NIM..."                                  |
| 80      | `optional($item->siswa)->nama`                     | `optional($item->mahasiswa)->nama`              |
| 83      | `optional($item->siswa)->nis`                      | `optional($item->mahasiswa)->nim`               |
| 145–170 | semua teks "Siswa...", key `siswa tidak terdaftar` | "Mahasiswa...", key `Mahasiswa tidak terdaftar` |
| 187     | `siswa_id: content`                                | `nim: content`                                  |
| 216     | "Masukkan NIS..."                                  | "Masukkan NIM..."                               |

---

## 16. landing.blade.php

| Baris    | Isi lama                           | Ganti dengan                             |
| -------- | ---------------------------------- | ---------------------------------------- |
| 196      | "Guru harus tulis tangan..."       | "Dosen harus tulis tangan..."            |
| 247      | "login sebagai admin atau guru"    | "login sebagai admin atau dosen"         |
| 310      | "Scanner QR Code Siswa"            | "Scanner QR Code Mahasiswa"              |
| 311      | "Siswa scan kartu pelajar"         | "Mahasiswa scan kartu mahasiswa"         |
| 331      | "daftar siswa sering alfa"         | "daftar mahasiswa sering alfa"           |
| 361      | "Alfa otomatis untuk siswa"        | "Alfa otomatis untuk mahasiswa"          |
| 371      | "setiap siswa punya kartu pelajar" | "setiap mahasiswa punya kartu mahasiswa" |
| 533, 535 | "kelas dan siswa", "wali kelas"    | "kelas dan mahasiswa", "dosen"           |

---

## 17. pages/panduan.blade.php

File ini berisi daftar fitur hard-coded sebagai teks. Perlu diganti menyeluruh:

- "Guru" → "Dosen"
- "siswa" → "mahasiswa"
- "wali kelas" → "dosen pengampu"
- "NIS" → "NIM"
- "Kartu Pelajar" → "Kartu Mahasiswa"
- "kelas" → "mata kuliah" (di konteks yang relevan)
- "orang tua" → dihapus atau diganti konteks yang sesuai

---

## Catatan Tambahan

### File yang sudah dipindah tapi masih ada false match

File-file berikut masih muncul di grep karena kata `guru` ada di **route name** `dosen.dashboard` yang belum diubah — akan selesai sendiri saat route + middleware diupdate:

- `pages/dosen/absensi.blade.php` (baris route)
- `pages/dosen/dashboard.blade.php` (sudah bersih dari variabel, tinggal route name)

### Dependensi dengan migration

`pengaturan.blade.php` (no. 4) — perubahan `nama_kampus` dan `pimpinan` harus dikerjakan **bersamaan** dengan migration DB, bukan sebelumnya.
