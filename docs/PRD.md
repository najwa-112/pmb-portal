1. Gambaran Umum
Sistem Informasi Penerimaan Mahasiswa Baru (PMB) merupakan website yang dikembangkan untuk menyediakan informasi penerimaan mahasiswa baru bagi calon mahasiswa. Dalam proyek ini, Politeknik Negeri Banjarmasin dijadikan sebagai institusi yang menjadi objek pengembangan sistem. Website ini membantu pengunjung memperoleh informasi mengenai jalur seleksi, program studi, fasilitas, berita, dan pengumuman. Selain itu, sistem menyediakan formulir minat calon mahasiswa serta halaman admin untuk mengelola informasi yang ditampilkan pada website.

2. Tujuan Proyek
 - Menyediakan informasi penerimaan mahasiswa baru secara terpusat.
 - Memudahkan calon mahasiswa memahami jalur seleksi yang tersedia.
 - Menyediakan formulir minat bagi calon mahasiswa.
 - Memudahkan pengelola memperbarui informasi website.
 - Menerapkan pembagian hak akses berdasarkan peran pengguna.

3. Pengguna Sistem
 - Pengunjung: Mengakses informasi dan mengisi formulir minat.
 - Admin: Mengelola seluruh fitur dan data sistem.
 - Editor: Mengelola konten tertentu sesuai hak akses.

4. Fitur Halaman Publik
 - Beranda dan hero section.
 - Sambutan institusi.
 - Berita.
 - Pengumuman.
 - Visi dan misi.
 - Program studi.
 - Fasilitas.
 - Informasi jalur seleksi.
 - Formulir minat calon mahasiswa.
 - Footer.

5. Fitur Halaman Admin
 - Dashboard.
 - CRUD berita.
 - CRUD pengumuman.
 - CRUD program studi.
 - CRUD fasilitas.
 - CRUD jalur seleksi.
 - Pengelolaan data formulir minat.
 - Manajemen pengguna.

6. Modul Khusus PMB
6.1 Jalur Seleksi (admission_paths)
 - Menampilkan daftar jalur seleksi kepada pengunjung.
 - Menampilkan informasi detail setiap jalur seleksi.
 - Admin dapat menambah, melihat, mengubah, dan menghapus data.
 - Admin dapat mengatur status publikasi jalur seleksi.
6.2 Form Minat Calon Mahasiswa (inquiries)
 - Pengunjung dapat mengisi formulir minat.
 - Sistem menyimpan data formulir ke database.
 - Admin dapat melihat dan mengelola data minat yang masuk.

7. Hak Akses Pengguna
Fitur	Admin	Editor
Dashboard	Ya	Ya
Berita	CRUD	CRUD
Pengumuman	CRUD	CRUD
Program Studi	CRUD	CRUD
Fasilitas	CRUD	CRUD
Jalur Seleksi	CRUD	Tidak
Form Minat	Kelola	Tidak
Manajemen Pengguna	CRUD	Tidak
Editor tidak diperbolehkan mengakses manajemen pengguna. Sistem harus mengembalikan HTTP 403 jika editor mencoba mengakses fitur tersebut.

8. Rancangan Tabel Database
Tabel utama yang direncanakan:
 - users
 - admission_paths
 - inquiries
 - news
 - announcements
 - study_programs
 - facilities

9. Kebutuhan Fungsional
 - Pengunjung dapat membuka halaman publik tanpa login.
 - Pengunjung dapat melihat informasi PMB.
 - Pengunjung dapat melihat jalur seleksi.
 - Pengunjung dapat mengirim formulir minat.
 - Sistem dapat menyimpan data formulir minat.
 - Admin dapat mengelola seluruh data.
 - Editor hanya dapat mengelola konten yang diizinkan.
 - Sistem menyediakan validasi input dari sisi server.
 - Sistem menyediakan pagination untuk daftar data.
 - Konten publik menggunakan slug yang unik.

10. Kebutuhan Nonfungsional
 - Sistem menggunakan Laravel 13.
 - Tampilan menggunakan Blade, Tailwind CSS, dan Alpine.js.
 - Database lokal menggunakan MySQL.
 - Database produksi menggunakan PostgreSQL melalui Supabase.
 - Penyimpanan gambar menggunakan Supabase Storage.
 - Password pengguna disimpan menggunakan hashing.
 - Website responsif pada ukuran layar 360px dan 1366px.
 - Sistem dapat diakses secara online melalui Vercel.

11. Kriteria Keberhasilan
Proyek dinyatakan berhasil apabila:
 - Seluruh halaman publik dapat diakses.
 - Modul jalur seleksi dan formulir minat berfungsi.
 - Data formulir minat tersimpan di database.
 - Admin dan editor memiliki hak akses sesuai ketentuan.
 - Editor tidak dapat mengakses manajemen pengguna dan memperoleh HTTP 403.
 - Terdapat minimal empat tabel utama selain tabel users.
 - Validasi server, pagination, dan slug unik diterapkan.
 - Terdapat minimal lima feature test.
 - Tampilan responsif pada ukuran 360px dan 1366px.
 - Website berhasil menggunakan database PostgreSQL dan di-deploy secara online.

12. Batasan Sistem
 - Website berfokus pada penyampaian informasi penerimaan mahasiswa baru.
 - Form minat bukan merupakan sistem pendaftaran mahasiswa secara penuh.
 - Sistem hanya memiliki dua peran utama, yaitu admin dan editor.
 - Politeknik Negeri Banjarmasin digunakan sebagai institusi contoh dalam proyek UAS ini, bukan sebagai klaim bahwa website merupakan situs resmi institusi.
 - Pengelolaan data dilakukan melalui halaman admin.