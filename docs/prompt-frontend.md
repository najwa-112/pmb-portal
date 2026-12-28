# PROMPT PEMBANGUNAN FRONTEND PMB POLIBAN

Bertindaklah sebagai senior Laravel frontend developer. Bangun frontend website Penerimaan Mahasiswa Baru (PMB) Poliban berdasarkan dokumen PRD dan desain Google Stitch yang tersedia di dalam proyek.

## 1. Sumber Referensi

Sebelum mulai mengerjakan, baca dan pahami:

- `AGENTS.md`
- `docs/PRD.md`
- `docs/prompt-desain.md`
- Seluruh file HTML di folder `design/`

Jadikan PRD sebagai sumber kebutuhan utama dan desain Stitch sebagai referensi visual.

## 2. Teknologi

Gunakan:
- Laravel 13
- Blade Template
- Tailwind CSS
- Alpine.js
- Vite

Gunakan struktur komponen Blade agar kode rapi, konsisten, dan mudah dikembangkan.

## 3. Halaman yang Harus Dibangun

Buat halaman frontend publik berikut:

1. Beranda
2. Profil Institusi
3. Jalur Seleksi
4. Program Studi
5. Fasilitas Kampus
6. Berita dan Pengumuman
7. Detail Berita
8. Form Minat Calon Mahasiswa

Semua halaman harus memiliki navigasi yang saling terhubung.

## 4. Pedoman Desain

Ikuti desain Google Stitch yang sudah tersedia.

Pertahankan identitas visual yang telah disepakati:

- Navy sebagai warna utama.
- Beige sebagai warna pendukung.
- Off-white sebagai warna latar.
- Terracotta sebagai warna aksen.

Pastikan penggunaan warna harmonis, tidak terlalu kontras, dan tidak terlihat monoton.

Gunakan tipografi, ukuran elemen, jarak, komposisi, tombol, kartu, dan susunan konten yang mendekati desain Stitch.

Jangan mengganti konsep desain tanpa alasan yang jelas.

## 5. Komponen Utama

Buat komponen yang dapat digunakan kembali, meliputi:

- Navbar
- Footer
- Hero section
- Tombol utama dan sekunder
- Kartu berita
- Kartu program studi
- Kartu fasilitas
- Kartu jalur seleksi
- Breadcrumb
- Form input dan select

## 6. Ketentuan Setiap Halaman

**Beranda:** menampilkan hero, pengenalan institusi, informasi jalur seleksi, program studi, berita terbaru, dan ajakan mengisi form minat.

**Profil Institusi:** menampilkan pengenalan institusi, informasi profil, visi, dan misi.

**Jalur Seleksi:** menampilkan daftar jalur seleksi dan informasi masing-masing jalur.

**Program Studi:** menampilkan daftar program studi dalam bentuk kartu yang terstruktur.

**Fasilitas Kampus:** menampilkan informasi fasilitas kampus dengan tata letak visual yang konsisten.

**Berita dan Pengumuman:** menampilkan daftar berita dan pengumuman serta tautan menuju halaman detail berita.

**Detail Berita:** menampilkan judul, gambar, tanggal publikasi jika tersedia, dan isi berita.

**Form Minat Calon Mahasiswa:** menyediakan input nama lengkap, email, nomor WhatsApp, asal sekolah, program studi yang diminati, jalur seleksi, dan pertanyaan tambahan.

## 7. Ketentuan Responsif

Pastikan tampilan berjalan baik pada:

- Desktop 1366 px.
- Mobile 360 px.

Navbar, kartu, gambar, teks, tombol, dan formulir harus menyesuaikan ukuran layar.

## 8. Ketentuan Konten

- Gunakan bahasa Indonesia.
- Jangan menampilkan tulisan "Contoh", "Dummy", atau "Sample" pada tampilan website.
- Jangan membuat klaim resmi, biaya, persyaratan, tanggal, atau informasi penerimaan yang belum terverifikasi.
- Gunakan konten ilustratif yang wajar jika data belum tersedia.
- Jangan mengarang informasi resmi institusi.

## 9. Ketentuan Pengembangan

- Periksa struktur proyek sebelum mengubah file.
- Gunakan Blade Layout dan komponen agar tidak terjadi pengulangan kode.
- Atur routing halaman publik melalui `routes/web.php`.
- Gunakan aset dan gambar yang tersedia dari desain Stitch jika memungkinkan.
- Jangan menyalin seluruh HTML hasil ekspor secara mentah apabila menyebabkan struktur Laravel menjadi tidak rapi.
- Pastikan seluruh halaman dapat diakses melalui route yang sesuai.
- Pastikan tidak ada tautan navigasi yang mengarah ke halaman kosong.
- Jangan mengubah konfigurasi database yang sudah berjalan.
- Jangan menghapus atau menimpa `AGENTS.md`, `docs/`, dan `design/`.

## 10. Batasan Pengerjaan

Fokus pada pembangunan frontend publik terlebih dahulu.

Jangan mengerjakan dashboard admin, autentikasi, CRUD, migrasi tabel tambahan, pengaturan role, atau backend form pada tahap ini. Fitur tersebut akan dikerjakan pada tahap backend berdasarkan PRD.

## 11. Pengujian

Setelah selesai:

1. Jalankan `npm run build`.
2. Periksa seluruh route halaman publik.
3. Jalankan aplikasi Laravel.
4. Periksa tampilan desktop dan mobile.
5. Perbaiki error yang ditemukan.

## 12. Laporan Hasil

Setelah pengerjaan, tampilkan:

- Daftar file yang dibuat.
- Daftar file yang diubah.
- Daftar route publik.
- Komponen Blade yang dibuat.
- Hasil build.
- Hasil pengujian halaman.
- Kendala yang belum terselesaikan.

Jangan mengklaim berhasil apabila belum benar-benar diuji.

Kerjakan secara bertahap dan prioritaskan kesesuaian dengan PRD serta desain Google Stitch.