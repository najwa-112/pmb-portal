# PROMPT PEMBANGUNAN BACKEND PMB POLIBAN

## 1. Tujuan Pengerjaan

Bangun backend untuk proyek Sistem Informasi Penerimaan Mahasiswa Baru (PMB Poliban) menggunakan Laravel 13 sesuai dengan ketentuan dalam `AGENTS.md` dan `docs/PRD.md`.

Pembangunan backend harus terintegrasi dengan frontend yang sudah selesai dibuat. Pertahankan desain, struktur halaman publik, komponen Blade, warna, dan responsivitas yang sudah ada.

## 2. Pemeriksaan Awal

Sebelum mengubah atau membuat file:

1. Baca `AGENTS.md` secara keseluruhan.
2. Baca `docs/PRD.md` secara keseluruhan.
3. Baca `docs/prompt-backend.md`.
4. Periksa struktur proyek Laravel yang sudah tersedia.
5. Periksa migration, model, controller, middleware, route, view, dan pengujian yang sudah ada.
6. Periksa kembali implementasi frontend agar backend dapat diintegrasikan tanpa merusak halaman publik.

Setelah pemeriksaan, sampaikan:
- Kondisi proyek saat ini.
- Fitur backend yang perlu dibuat.
- File yang akan dibuat atau diubah.
- Urutan pengerjaan.
- Potensi masalah dan cara menghindarinya.

**Jangan mengubah file apa pun sebelum rencana pemeriksaan disampaikan dan mendapatkan persetujuan.**

## 3. Teknologi

Gunakan:
- Laravel 13.
- PHP sesuai versi proyek.
- Blade.
- Tailwind CSS.
- Alpine.js.
- MySQL untuk pengembangan lokal.
- PostgreSQL untuk database produksi melalui Supabase.
- Supabase Storage untuk penyimpanan gambar pada tahap integrasi produksi.

Ikuti standar Laravel dan gunakan Eloquent ORM.

## 4. Database dan Migration

Buat struktur database sesuai PRD dengan tabel berikut:

1. `users`
2. `admission_paths`
3. `inquiries`
4. `news`
5. `announcements`
6. `study_programs`
7. `facilities`

Ketentuan:
- Buat migration untuk setiap tabel.
- Tentukan tipe data, relasi, dan foreign key yang sesuai.
- Gunakan timestamps.
- Terapkan slug unik pada konten publik yang memerlukannya.
- Gunakan migration dan Eloquent, bukan raw SQL.
- Siapkan seeder untuk data awal yang diperlukan.
- Jangan menghapus atau mereset database yang sudah ada.
- Jangan menjalankan `migrate:fresh` atau perintah destruktif tanpa persetujuan.

## 5. Autentikasi dan Hak Akses

Buat sistem login untuk pengelola website.

Terdapat dua role:

**Admin**
- Memiliki akses penuh terhadap seluruh modul admin.
- Dapat mengelola pengguna.
- Dapat mengelola jalur seleksi.
- Dapat mengelola data minat calon mahasiswa.
- Dapat mengelola berita, pengumuman, program studi, dan fasilitas.

**Editor**
- Dapat mengelola berita.
- Dapat mengelola pengumuman.
- Dapat mengelola program studi.
- Dapat mengelola fasilitas.
- Tidak boleh mengelola pengguna.
- Tidak boleh mengelola jalur seleksi.
- Tidak boleh mengelola data minat calon mahasiswa.

Ketentuan keamanan:
- Gunakan middleware, policy, atau mekanisme otorisasi Laravel yang sesuai.
- Validasi hak akses di sisi server.
- Editor yang mengakses halaman pengelolaan pengguna harus mendapatkan HTTP 403.
- Jangan hanya menyembunyikan tombol atau menu sebagai pengamanan.

## 6. Pengelolaan Data (CRUD)

Buat fitur tambah, tampil, edit, dan hapus untuk modul:

- Jalur seleksi.
- Berita.
- Pengumuman.
- Program studi.
- Fasilitas.

Buat pengelolaan data minat calon mahasiswa dengan fitur:
- Menampilkan daftar data.
- Melihat detail data.
- Mengelola data sesuai kebutuhan administrasi.

Terapkan:
- Form Request untuk validasi.
- Pagination pada daftar data.
- Slug unik untuk konten publik.
- Penanganan kesalahan dan pesan berhasil.
- Konfirmasi sebelum penghapusan data.
- Validasi upload gambar jika modul menggunakan gambar.

## 7. Modul Khusus PMB

### A. Jalur Seleksi

Gunakan tabel `admission_paths`.

Fitur:
- Menampilkan daftar jalur seleksi.
- Menampilkan detail jalur seleksi.
- Admin dapat menambah, mengubah, menghapus, dan mengatur status publikasi.
- Pengunjung hanya dapat melihat jalur seleksi yang dipublikasikan.

### B. Form Minat Calon Mahasiswa

Gunakan tabel `inquiries`.

Fitur:
- Form minat pada halaman publik dapat mengirimkan data ke server.
- Validasi seluruh input di sisi server.
- Simpan data ke database.
- Tampilkan pesan berhasil atau gagal kepada pengunjung.
- Admin dapat melihat dan mengelola data minat calon mahasiswa.
- Editor tidak boleh mengakses data tersebut.

Jangan mengubah form menjadi sistem pendaftaran mahasiswa penuh. Form ini hanya untuk pencatatan minat calon mahasiswa sesuai PRD.

## 8. Integrasi dengan Frontend

Integrasikan backend dengan halaman publik yang sudah tersedia.

Ketentuan:
- Pertahankan desain Stitch yang sudah diterapkan.
- Jangan menghapus komponen Blade yang sudah dibuat.
- Ganti data ilustratif dengan data dari database secara bertahap.
- Hubungkan form minat dengan penyimpanan database.
- Pastikan halaman publik tetap dapat diakses.
- Pastikan halaman detail berita menggunakan slug.
- Jangan mengubah tampilan tanpa alasan teknis yang jelas.

## 9. Dashboard Admin

Buat halaman dashboard admin untuk:
- Ringkasan jumlah data.
- Jumlah berita.
- Jumlah pengumuman.
- Jumlah program studi.
- Jumlah fasilitas.
- Jumlah jalur seleksi.
- Jumlah data minat calon mahasiswa.

Tampilkan menu berdasarkan hak akses masing-masing role.

## 10. Pengujian

Buat minimal lima feature test yang mencakup:

1. Login berhasil dan gagal.
2. Admin dapat mengakses modul yang menjadi haknya.
3. Editor dapat mengakses modul konten yang diizinkan.
4. Editor mendapatkan HTTP 403 ketika mengakses pengelolaan pengguna.
5. Form minat berhasil menyimpan data dan menolak input yang tidak valid.

Tambahkan pengujian lain jika diperlukan.

Jalankan pengujian dan perbaiki kesalahan sebelum menyatakan backend selesai.

## 11. Batasan Pengerjaan

- Jangan mengubah `AGENTS.md`, `docs/PRD.md`, dan desain Stitch tanpa persetujuan.
- Jangan menghapus fitur frontend yang sudah selesai.
- Jangan menggunakan data sensitif atau kredensial secara langsung di kode.
- Jangan memasukkan `.env`, API key, password, atau secret ke Git.
- Jangan melakukan perubahan database yang berisiko tanpa persetujuan.
- Jangan mengklaim fitur berhasil sebelum benar-benar diuji.

## 12. Urutan Pengerjaan

Kerjakan secara bertahap:

1. Pemeriksaan proyek dan penyampaian rencana.
2. Pembuatan model dan migration.
3. Pembuatan seeder.
4. Autentikasi dan role Admin/Editor.
5. Dashboard admin.
6. CRUD seluruh modul.
7. Integrasi jalur seleksi dan form minat.
8. Integrasi data database dengan frontend publik.
9. Pengujian fitur dan hak akses.
10. Pemeriksaan akhir.

Setiap tahap harus disampaikan hasilnya sebelum melanjutkan ke tahap berikutnya.

**Prioritas utama: backend harus sesuai PRD, aman, teruji, dan tidak merusak frontend yang telah selesai dibuat.**