Yang Perlu Diganti                                                                                                                                                                            
                                                                                                                                                                                                
  1. Terminologi Utama (Database + Code + UI)                                                                                                                                                   
                                                                                                                                                                                                
  ┌─────────────────────┬──────────────────────────┬─────────────────────────────────┐                                                                                                          
  │       Sekolah       │          Kampus          │              Scope              │                                                                                                          
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤  
  │ siswa               │ mahasiswa                │ table, model, controller, views │  
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ guru / wali_kelas   │ dosen / dosen_pembimbing │ table, model, controller, views │                                                                                                          
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ kelas (7A, 8A, dll) │ kelas / mata_kuliah      │ tergantung konsep               │                                                                                                          
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ NIS                 │ NIM                      │ field di DB + UI                │                                                                                                          
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ NIP                 │ NIDN / NIP               │ field di DB + UI                │  
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ nama_sekolah        │ nama_kampus              │ tabel pengaturan                │  
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ kepala_sekolah      │ rektor / dekan           │ tabel pengaturan                │  
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ kartu_pelajar       │ kartu_mahasiswa          │ view + route                    │  
  ├─────────────────────┼──────────────────────────┼─────────────────────────────────┤                                                                                                          
  │ tahun_ajaran        │ tahun_akademik           │ opsional, bisa tetap            │  
  └─────────────────────┴──────────────────────────┴─────────────────────────────────┘                                                                                                          
                    
  2. Database Migrations (Perlu Dibuat Ulang atau Dimodifikasi)                                                                                                                                 
                    
  - Tabel siswa → rename ke mahasiswa, ganti kolom nis → nim, hapus/ganti nama_orang_tua                                                                                                        
  - Tabel wali_kelas → rename ke dosen, ganti kolom jika ada yang spesifik sekolah  
  - Tabel kelas → sesuaikan nama (misal tambah program_studi, semester_ke)                                                                                                                      
  - Tabel pengaturan → ganti nama_sekolah → nama_kampus, kepala_sekolah → pimpinan                                                                                                              
                                                                                                                                                                                                
  3. Models                                                                                                                                                                                     
                                                                                                                                                                                                
  - Siswa.php → Mahasiswa.php                                                                                                                                                                   
  - WaliKelas.php → Dosen.php  
  - Update semua relationship di model lain                                                                                                                                                     
                                                                                                                                                                                                
  4. Controllers & Routes  
                                                                                                                                                                                                
  - SiswaController → MahasiswaController  
  - WaliKelasController → DosenController  
  - Semua route admin.siswa.* → admin.mahasiswa.*                                                                                                                                               
  - Semua route admin.wali-kelas.* → admin.dosen.*                                                                                                                                              
                                                                                                                                                                                                
  5. Views (Paling Banyak)                                                                                                                                                                      
                    
  - Semua teks "Siswa" → "Mahasiswa", "Guru" → "Dosen"                                                                                                                                          
  - Landing page (saat ini mengandung teks school-specific)  
  - Label form, judul halaman, breadcrumb                                                                                                                                                       
  - Export PDF (Kartu Pelajar → Kartu Mahasiswa, header rekap)                                                                                                                                  
  - Tabel pengaturan yang menampilkan nama sekolah/kepala sekolah                                                                                                                               
                                                                                                                                                                                                
  6. Seeders                                                                                                                                                                                    
                                                                                                                                                                                                
  - DatabaseSeeder → ganti email admin (admin@smp.sch.id → sesuai kampus), nama institusi                                                                                                       
  - GuruSeeder → DosenSeeder (ubah nama, NIP/NIDN, email domain)  
  - KelasSeeder → sesuaikan nama kelas (tidak lagi "7A, 8A, 9A")                                                                                                                                
  - SiswaSeeder → MahasiswaSeeder (ubah format NIM, range umur, hapus nama_orang_tua jika tidak diperlukan)                                                                                     
                                                                                                                                                                                                
  ---                                                                                                                                                                                           
  Pendekatan yang Disarankan                                                                                                                                                                    
                              
  Opsi A — Rename bertahap (lebih aman, tidak break semua sekaligus):  
  Mulai dari DB migration → models → controllers → views, satu per satu.                                                                                                                        
                                                                                                                                                                                                
  Opsi B — Buat fresh dengan struktur baru (lebih bersih, tapi butuh waktu lebih lama).                                                                                                         
                                                                                                                                                                                                
  Apakah Anda ingin saya mulai mengerjakan perubahannya? Jika iya, konfirmasi dulu:                                                                                                             
  1. Apakah kelas tetap pakai konsep kelas, atau berganti ke mata_kuliah?  
  2. Apakah field nama_orang_tua di mahasiswa masih dibutuhkan?                                                                                                                                 
  3. Apakah role guru di tabel users diganti jadi dosen?  
