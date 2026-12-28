# AGENTS.md

## 1. Identitas Proyek

Proyek ini merupakan Sistem Informasi Penerimaan Mahasiswa Baru (PMB) dengan Politeknik Negeri Banjarmasin sebagai institusi yang menjadi objek pengembangan sistem.

Pengembangan proyek dilakukan untuk memenuhi tugas UAS Desain Web.

## 2. Acuan Pengembangan

- Gunakan `docs/PRD.md` sebagai sumber utama kebutuhan dan ketentuan proyek.
- Jangan menambahkan fitur yang bertentangan dengan PRD.
- Pastikan seluruh fitur yang dikembangkan sesuai dengan kebutuhan proyek.
- Jika terdapat perubahan kebutuhan, sesuaikan dokumentasi sebelum mengubah implementasi.

## 3. Teknologi yang Digunakan

- Framework: Laravel 13.
- Bahasa pemrograman: PHP.
- Frontend: Blade, Tailwind CSS, dan Alpine.js.
- Database lokal: MySQL.
- Database produksi: PostgreSQL melalui Supabase.
- Penyimpanan gambar: Supabase Storage.
- Deployment: Vercel.

## 4. Struktur dan Kualitas Kode

- Gunakan struktur folder dan pola pengembangan Laravel.
- Pisahkan tanggung jawab antara Controller, Model, View, dan komponen lainnya.
- Gunakan Eloquent ORM untuk interaksi database.
- Gunakan Migration dan Seeder untuk pengelolaan struktur serta data awal database.
- Hindari penggunaan raw SQL jika dapat menggunakan Eloquent.
- Gunakan penamaan file, class, method, dan variabel yang jelas dan konsisten.
- Hindari pengulangan kode yang tidak diperlukan.
- Jangan menghapus atau mengubah kode yang sudah berfungsi tanpa alasan yang jelas.

## 5. Database

- Gunakan tabel sesuai rancangan pada `docs/PRD.md`.
- Buat migration untuk setiap tabel.
- Gunakan relasi antar tabel jika diperlukan.
- Pastikan kolom yang membutuhkan nilai unik memiliki aturan unique.
- Gunakan slug unik untuk konten publik.
- Jangan menjalankan `migrate:fresh` karena dapat menghapus seluruh data database.

## 6. Hak Akses dan Keamanan

- Sistem memiliki dua peran, yaitu Admin dan Editor.
- Admin memiliki akses ke seluruh fitur.
- Editor hanya dapat mengelola berita, pengumuman, program studi, dan fasilitas.
- Editor tidak boleh mengakses jalur seleksi, data formulir minat, dan manajemen pengguna.
- Terapkan middleware, Policy, atau mekanisme otorisasi Laravel yang sesuai.
- Pastikan akses yang tidak diizinkan menghasilkan HTTP 403.
- Gunakan validasi server-side untuk setiap input.
- Jangan menyimpan password dalam bentuk teks biasa.
- Jangan memasukkan file `.env`, password, API key, atau informasi rahasia ke GitHub.

## 7. Tampilan dan Responsivitas

- Buat tampilan yang konsisten dengan desain yang telah disetujui.
- Gunakan Blade, Tailwind CSS, dan Alpine.js sesuai kebutuhan.
- Pastikan tampilan dapat digunakan pada perangkat desktop dan mobile.
- Uji responsivitas pada lebar layar 360px dan 1366px.
- Pastikan navigasi dan formulir mudah digunakan.

## 8. Fitur Utama dan Modul Khusus

Prioritaskan implementasi fitur sesuai PRD, termasuk:

- Halaman publik PMB.
- Berita dan pengumuman.
- Program studi dan fasilitas.
- Jalur seleksi melalui tabel `admission_paths`.
- Form minat calon mahasiswa melalui tabel `inquiries`.
- Dashboard admin.
- Manajemen pengguna berdasarkan peran.

Modul jalur seleksi dan form minat merupakan fitur khusus yang harus berfungsi dengan baik.

## 9. Validasi dan Pengujian

- Gunakan Form Request atau validasi Laravel yang sesuai.
- Terapkan pagination pada daftar data.
- Buat minimal lima feature test.
- Sertakan pengujian pembatasan akses Editor.
- Pastikan Editor mendapatkan HTTP 403 ketika mencoba mengakses manajemen pengguna.
- Perbaiki error sebelum melanjutkan ke tahap berikutnya.

## 10. Aturan Penggunaan Agent

- Baca `docs/PRD.md` sebelum memulai pekerjaan.
- Pahami struktur proyek sebelum membuat atau mengubah file.
- Jelaskan tujuan perubahan sebelum melakukan implementasi yang besar.
- Jangan membuat fitur tambahan tanpa persetujuan.
- Jangan mengubah teknologi yang sudah ditetapkan.
- Berikan penjelasan mengenai file yang dibuat atau diubah.
- Berikan instruksi pengujian setelah menyelesaikan setiap fitur.
- Utamakan kode yang mudah dipahami dan dapat dijelaskan oleh mahasiswa saat demonstrasi UAS.

## 11. Ketentuan Deployment

- Gunakan Supabase PostgreSQL sebagai database produksi.
- Gunakan Supabase Storage untuk penyimpanan gambar.
- Siapkan konfigurasi deployment untuk Vercel.
- Pastikan informasi rahasia disimpan melalui environment variables.
- Lakukan pengujian halaman publik dan admin setelah deployment.
