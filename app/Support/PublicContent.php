<?php

namespace App\Support;

/**
 * Data konten ilustratif untuk halaman publik PMB Poliban.
 *
 * Konten ini hanya digunakan sebagai referensi tampilan frontend pada tahap
 * pengembangan antarmuka. Belum terhubung ke database atau proses publikasi resmi.
 */
class PublicContent
{
    public static function navigation(): array
    {
        return [
            ['label' => 'Beranda', 'route' => 'home'],
            ['label' => 'Profil', 'route' => 'profil'],
            ['label' => 'Jalur Seleksi', 'route' => 'jalur-seleksi'],
            ['label' => 'Program Studi', 'route' => 'program-studi'],
            ['label' => 'Fasilitas', 'route' => 'fasilitas'],
            ['label' => 'Berita & Pengumuman', 'route' => 'berita'],
        ];
    }

    public static function admissionPaths(): array
    {
        return [
            [
                'slug' => 'snbp',
                'code' => 'SNBP',
                'badge' => 'Jalur Prestasi',
                'badge_style' => 'terracotta',
                'title' => 'Seleksi Nasional Berdasarkan Prestasi',
                'subtitle' => 'Penelusuran Nilai Rapor & Prestasi Akademik',
                'summary' => 'Jalur seleksi nasional tanpa tes tulis yang diperuntukkan bagi siswa kelas akhir SMA, SMK, dan MA berdasarkan rekam jejak akademik di sekolah.',
                'level' => 'Jenjang D3 & D4',
                'overview' => 'Jalur ini menitikberatkan pemantauan prestasi belajar selama masa sekolah menengah. Calon mahasiswa yang tertarik dapat mempelajari mekanisme pendaftaran nasional serta kesesuaian pilihan program studi vokasi lebih awal.',
                'requirements' => [
                    'Menyiapkan data akademik dan identitas sesuai ketentuan yang berlaku pada jalur ini.',
                    'Memastikan sekolah asal telah mendukung proses pengisian data prestasi.',
                    'Menyesuaikan pilihan program studi dengan minat bidang rekayasa atau tata niaga.',
                ],
                'stages' => [
                    'Pengenalan jalur dan pemetaan minat program studi',
                    'Penyiapan data akademik serta dokumen pendukung',
                    'Pendaftaran dan evaluasi sesuai mekanisme jalur',
                    'Pengumuman hasil melalui kanal informasi resmi institusi',
                ],
            ],
            [
                'slug' => 'snbt',
                'code' => 'SNBT',
                'badge' => 'Jalur Tes',
                'badge_style' => 'beige',
                'title' => 'Seleksi Nasional Berdasarkan Tes',
                'subtitle' => 'Ujian Tulis Berbasis Komputer (UTBK)',
                'summary' => 'Seleksi nasional berbasis hasil ujian tertulis untuk menjaring calon mahasiswa dengan kemampuan penalaran dan literasi yang terstandar.',
                'level' => 'Jenjang D3 & D4',
                'overview' => 'Jalur ini menggunakan hasil ujian nasional sebagai acuan evaluasi. Calon mahasiswa disarankan memahami alur pendaftaran, pilihan program studi, serta tahapan ujian yang diumumkan secara nasional.',
                'requirements' => [
                    'Menyiapkan identitas dan data kelulusan yang diperlukan saat pendaftaran.',
                    'Memilih program studi serta lokasi ujian sesuai ketentuan yang berlaku.',
                    'Mengikuti seluruh tahapan ujian sesuai jadwal yang diumumkan.',
                ],
                'stages' => [
                    'Registrasi akun dan pengisian data peserta',
                    'Pemilihan program studi dan sesi ujian',
                    'Pelaksanaan ujian berbasis komputer',
                    'Pengumuman hasil melalui kanal informasi resmi institusi',
                ],
            ],
            [
                'slug' => 'mandiri',
                'code' => 'MANDIRI',
                'badge' => 'Seleksi Lokal',
                'badge_style' => 'soft',
                'title' => 'Seleksi Mandiri Poliban',
                'subtitle' => 'Ujian Lokal & Portofolio Vokasi',
                'summary' => 'Kesempatan seleksi mandiri yang diselenggarakan langsung oleh Politeknik Negeri Banjarmasin bagi calon mahasiswa yang ingin mendaftar melalui jalur lokal.',
                'level' => 'Jenjang D3 & D4',
                'overview' => 'Jalur mandiri memberi ruang bagi calon mahasiswa untuk mengikuti proses seleksi yang diselenggarakan di lingkungan kampus. Informasi teknis, bentuk evaluasi, dan jadwal mengacu pada pengumuman yang diterbitkan institusi.',
                'requirements' => [
                    'Menyiapkan berkas identitas, rapor, dan bukti kelulusan yang diminta.',
                    'Memeriksa kesesuaian minat dengan program studi yang tersedia.',
                    'Menyiapkan dokumen pendukung bila diperlukan untuk evaluasi portofolio.',
                ],
                'stages' => [
                    'Pendaftaran melalui kanal informasi PMB yang ditetapkan',
                    'Verifikasi berkas administrasi',
                    'Pelaksanaan evaluasi sesuai mekanisme jalur mandiri',
                    'Pengumuman hasil melalui kanal informasi resmi institusi',
                ],
            ],
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            [
                'key' => 'd3-teknik-sipil',
                'name' => 'Teknik Sipil',
                'degree' => 'D3',
                'level_label' => 'D3 (Diploma 3)',
                'field' => 'Rekayasa',
                'department' => 'Teknik Sipil & Kebumian',
                'image' => '/images/prodi_sipil.jpg',
                'image_alt' => 'Mahasiswa mempelajari gambar konstruksi dalam praktik teknik sipil',
                'description' => 'Membekali kemampuan perencanaan bangunan gedung, infrastruktur jalan, jembatan, pengujian material, dan pengawasan proyek konstruksi.',
                'topics' => ['Perencanaan Struktur', 'Pengujian Material', 'Pengawasan Konstruksi'],
            ],
            [
                'key' => 'd3-teknik-mesin',
                'name' => 'Teknik Mesin',
                'degree' => 'D3',
                'level_label' => 'D3 (Diploma 3)',
                'field' => 'Rekayasa',
                'department' => 'Jurusan Teknik Mesin',
                'image' => '/images/prodi_mesin.jpg',
                'image_alt' => 'Mahasiswa praktik permesinan di bengkel vokasi',
                'description' => 'Mempelajari bidang manufaktur, perancangan elemen mesin, pemeliharaan peralatan industri, serta pengoperasian sistem permesinan.',
                'topics' => ['Manufaktur', 'Perancangan Mesin', 'Pemeliharaan Industri'],
            ],
            [
                'key' => 'd3-administrasi-bisnis',
                'name' => 'Administrasi Bisnis',
                'degree' => 'D3',
                'level_label' => 'D3 (Diploma 3)',
                'field' => 'Tata Niaga',
                'department' => 'Administrasi Bisnis',
                'image' => '/images/prodi_administrasi_bisnis.jpg',
                'image_alt' => 'Mahasiswa berdiskusi mengenai perencanaan bisnis',
                'description' => 'Mempelajari pengelolaan perkantoran modern, administrasi niaga, pemasaran digital, layanan pelanggan, serta tata kelola operasional usaha.',
                'topics' => ['Administrasi Niaga', 'Pemasaran Digital', 'Tata Kelola Operasional'],
            ],
            [
                'key' => 'd4-teknik-informatika',
                'name' => 'Teknik Informatika',
                'degree' => 'D4',
                'level_label' => 'D4 (Sarjana Terapan)',
                'field' => 'Rekayasa',
                'department' => 'Jurusan Teknik Elektro',
                'image' => '/images/prodi_informatika.jpg',
                'image_alt' => 'Mahasiswa praktik pemrograman di laboratorium komputer',
                'description' => 'Fokus pada rekayasa perangkat lunak, pengembangan sistem informasi, jaringan komputer, serta keamanan aplikasi digital.',
                'topics' => ['Rekayasa Perangkat Lunak', 'Sistem Informasi', 'Jaringan & Keamanan'],
            ],
            [
                'key' => 'd4-akuntansi-syariah',
                'name' => 'Akuntansi Lembaga Keuangan Syariah',
                'degree' => 'D4',
                'level_label' => 'D4 (Sarjana Terapan)',
                'field' => 'Tata Niaga',
                'department' => 'Jurusan Akuntansi',
                'image' => '/images/prodi_akuntansi.jpg',
                'image_alt' => 'Mahasiswa akuntansi berdiskusi di ruang seminar',
                'description' => 'Mengembangkan kompetensi pelaporan keuangan digital, audit internal, tata kelola lembaga keuangan syariah, serta analisis pembiayaan.',
                'topics' => ['Pelaporan Keuangan', 'Audit Internal', 'Tata Kelola Keuangan'],
            ],
            [
                'key' => 'd4-teknologi-rekayasa-otomasi',
                'name' => 'Teknologi Rekayasa Otomasi',
                'degree' => 'D4',
                'level_label' => 'D4 (Sarjana Terapan)',
                'field' => 'Rekayasa',
                'department' => 'Jurusan Teknik Elektro',
                'image' => '/images/prodi_elektro.jpg',
                'image_alt' => 'Mahasiswa menguji panel kendali otomasi industri',
                'description' => 'Mempelajari sistem kendali industri, instrumentasi elektronik, pemrograman PLC, dan integrasi otomasi berbasis sensor.',
                'topics' => ['Sistem Kendali', 'Instrumentasi', 'Otomasi Industri'],
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'title' => 'Laboratorium Terpadu',
                'category' => 'Fasilitas Utama',
                'field' => 'Sarana Akademik',
                'image' => '/images/fasilitas_lab.jpg',
                'image_alt' => 'Gedung laboratorium terpadu lingkungan kampus vokasi',
                'description' => 'Menyediakan ruang pengujian material, instrumentasi elektronika, serta simulasi sistem teknik bagi mahasiswa program studi rekayasa dan terapan.',
                'detail' => 'Laboratorium terpadu mendukung praktikum terarah, pengujian teknis, dan penyusunan karya tugas akhir berbasis percobaan di lingkungan pembelajaran vokasi.',
                'featured' => true,
                'badge_style' => 'terracotta',
            ],
            [
                'title' => 'Ruang Praktik & Bengkel',
                'category' => 'Praktik Vokasi',
                'field' => 'Sarana Praktik',
                'image' => '/images/prodi_mesin.jpg',
                'image_alt' => 'Mahasiswa berlatih di ruang praktik dan bengkel mesin vokasi',
                'description' => 'Area kerja praktik dengan perhatian pada keselamatan kerja untuk latihan manufaktur, instalasi kelistrikan, konstruksi sipil, serta perakitan perangkat keras.',
                'detail' => 'Ruang praktik dan bengkel menjadi tempat pembelajaran keterampilan teknis langsung yang melengkapi pemahaman teori di ruang kelas.',
                'featured' => true,
                'badge_style' => 'tint',
            ],
            [
                'title' => 'Ruang Kelas',
                'category' => 'Perkuliahan Teori',
                'field' => 'Sarana Belajar',
                'image' => '/images/fasilitas_ruang_kelas.jpg',
                'image_alt' => 'Ruang kelas perkuliahan yang bersih dan terang',
                'description' => 'Ruang belajar dengan perangkat presentasi multimedia untuk diskusi kelas, studi kasus, dan penyampaian materi akademik.',
                'detail' => 'Tata ruang kelas dirancang mendukung interaksi antara dosen dan mahasiswa melalui pembelajaran kolaboratif maupun ceramah interaktif.',
                'featured' => false,
                'badge_style' => 'tint',
            ],
            [
                'title' => 'Perpustakaan',
                'category' => 'Referensi & Literasi',
                'field' => 'Sarana Belajar',
                'image' => '/images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'Perpustakaan dan ruang baca mahasiswa',
                'description' => 'Menyediakan koleksi buku ajar vokasi, tugas akhir, akses repositori digital, serta ruang baca tenang untuk belajar mandiri.',
                'detail' => 'Layanan perpustakaan membantu mahasiswa menemukan referensi akademik, literatur teknis, serta sumber belajar tambahan untuk tugas dan riset terapan.',
                'featured' => false,
                'badge_style' => 'tint',
            ],
            [
                'title' => 'Fasilitas Komputer',
                'category' => 'Teknologi Informasi',
                'field' => 'Sarana Digital',
                'image' => '/images/prodi_informatika.jpg',
                'image_alt' => 'Laboratorium komputer dan jaringan kampus',
                'description' => 'Laboratorium komputer dengan akses jaringan kampus untuk pemrograman, desain CAD, pengolahan data, dan praktik berbasis komputer.',
                'detail' => 'Sarana komputer mendukung praktik pemrograman, pemodelan teknis, pengelolaan data akuntansi, serta simulasi sistem informasi.',
                'featured' => false,
                'badge_style' => 'tint',
            ],
            [
                'title' => 'Area Kampus',
                'category' => 'Lingkungan Terbuka',
                'field' => 'Sarana Penunjang',
                'image' => '/images/fasilitas_area_kampus.jpg',
                'image_alt' => 'Area terbuka hijau dan selasar kampus',
                'description' => 'Kawasan kampus dengan jalur pejalan kaki teduh, ruang duduk terbuka, dan akses antar-gedung jurusan yang nyaman.',
                'detail' => 'Area terbuka memberi ruang beristirahat, berdiskusi, dan beraktivitas di luar ruangan selama kegiatan perkuliahan di kampus.',
                'featured' => false,
                'badge_style' => 'tint',
            ],
        ];
    }

    public static function studentFacilities(): array
    {
        return [
            [
                'icon' => 'groups',
                'title' => 'Sekretariat Organisasi Mahasiswa',
                'description' => 'Ruang koordinasi bagi himpunan jurusan dan unit kegiatan mahasiswa untuk merencanakan program kerja serta kompetisi.',
            ],
            [
                'icon' => 'co_present',
                'title' => 'Aula & Ruang Seminar',
                'description' => 'Digunakan untuk kuliah umum, seminar karier industri, pameran inovasi mahasiswa, dan kegiatan orientasi kampus.',
            ],
            [
                'icon' => 'sports_basketball',
                'title' => 'Sarana Olahraga & Minat Bakat',
                'description' => 'Lapangan serbaguna dan ruang latihan seni untuk menjaga kebugaran serta menyalurkan bakat non-akademik mahasiswa.',
            ],
            [
                'icon' => 'local_cafe',
                'title' => 'Kantin & Layanan Kemahasiswaan',
                'description' => 'Area makan, tempat ibadah, serta layanan administrasi kemahasiswaan yang mudah diakses dari seluruh gedung.',
            ],
        ];
    }

    public static function news(): array
    {
        return [
            [
                'slug' => 'mengenal-pendidikan-vokasi-dan-ragam-jalur-seleksi',
                'type' => 'Berita',
                'category' => 'Sosialisasi Vokasi',
                'title' => 'Mengenal Pendidikan Vokasi dan Ragam Jalur Seleksi bagi Calon Mahasiswa Baru',
                'excerpt' => 'Gambaran umum mengenai karakteristik pembelajaran vokasi jenjang Diploma 3 dan Sarjana Terapan, pemetaan minat program studi, serta persiapan awal mengikuti tahapan penerimaan mahasiswa baru.',
                'image' => '/images/berita_sosialisasi.jpg',
                'image_alt' => 'Kegiatan sosialisasi pendidikan vokasi bersama siswa sekolah menengah',
                'published_at' => null,
                'body' => [
                    'Pendidikan vokasi menekankan penguasaan keterampilan terapan yang diperoleh melalui perpaduan pembelajaran teori, praktik laboratorium, bengkel kerja, serta pengalaman proyek. Bagi calon mahasiswa, memahami karakteristik ini sejak awal membantu menentukan jenjang dan bidang keahlian yang paling sesuai dengan minat.',
                    'Di lingkungan Politeknik Negeri Banjarmasin, pilihan jenjang Diploma 3 dan Sarjana Terapan membuka kesempatan untuk mendalami bidang rekayasa maupun tata niaga. Setiap bidang memiliki fokus pembelajaran yang berbeda, sehingga pemetaan minat menjadi langkah penting sebelum memilih program studi.',
                    'Pada sisi penerimaan, calon mahasiswa dapat meninjau gambaran jalur seleksi yang tersedia, memahami perbedaan mekanisme masing-masing jalur, dan menyiapkan informasi pendukung sesuai ketentuan yang diumumkan melalui kanal resmi institusi. Informasi yang diperbarui secara berkala membantu calon pendaftar mengikuti tahapan dengan lebih terarah.',
                    'Portal pengembangan ini menyajikan ringkasan informasi untuk membantu pengunjung mengenali pilihan yang tersedia. Untuk ketentuan, jadwal, dan persyaratan yang bersifat final, selalu rujuk pengumuman resmi dari institusi.',
                ],
            ],
            [
                'slug' => 'peran-kemitraan-industri-dalam-pembelajaran-praktik',
                'type' => 'Berita',
                'category' => 'Kemitraan Industri',
                'title' => 'Peran Kemitraan Industri dalam Pembelajaran Praktik Pendidikan Vokasi',
                'excerpt' => 'Kolaborasi antara perguruan tinggi vokasi dan dunia usaha dalam mendukung pembelajaran berbasis praktik serta pengalaman magang mahasiswa.',
                'image' => '/images/hero_campus_vokasi.jpg',
                'image_alt' => 'Mahasiswa vokasi berkolaborasi dalam kegiatan praktik',
                'published_at' => null,
                'body' => [
                    'Kemitraan dengan dunia usaha dan dunia industri merupakan salah satu penunjang pembelajaran vokasi. Melalui kolaborasi ini, mahasiswa dapat memperoleh gambaran proses kerja, standar operasional, serta tuntutan keterampilan yang berlaku di lapangan.',
                    'Pembelajaran yang terhubung dengan industri membantu menjembatani materi akademik dengan penerapan teknis. Kegiatan seperti studi lapangan, proyek bersama, dan magang memberi kesempatan bagi mahasiswa untuk membangun pengalaman praktis sebelum memasuki dunia kerja.',
                    'Bagi calon mahasiswa, informasi mengenai pendekatan pembelajaran ini dapat menjadi bahan pertimbangan dalam memilih program studi yang selaras dengan minat karier dan bidang industri yang ingin digeluti.',
                ],
            ],
            [
                'slug' => 'pembelajaran-berbasis-proyek-dan-karya-terapan',
                'type' => 'Berita',
                'category' => 'Kegiatan Kampus',
                'title' => 'Pembelajaran Berbasis Proyek dan Pengembangan Karya Terapan Mahasiswa',
                'excerpt' => 'Mengenal pendekatan pembelajaran di laboratorium dan bengkel praktik yang mendorong mahasiswa menghasilkan karya teknologi terapan.',
                'image' => '/images/prodi_informatika.jpg',
                'image_alt' => 'Mahasiswa mengembangkan proyek aplikasi di laboratorium',
                'published_at' => null,
                'body' => [
                    'Pembelajaran berbasis proyek mengajak mahasiswa menyelesaikan permasalahan nyata melalui serangkaian tahapan perancangan, pelaksanaan, pengujian, dan penyajian hasil. Pendekatan ini menempatkan keterampilan praktis sebagai bagian dari proses belajar sehari-hari.',
                    'Di laboratorium dan bengkel praktik, mahasiswa dibiasakan bekerja dengan alat, perangkat lunak, serta metode pengujian yang relevan dengan bidang keahliannya. Karya yang dihasilkan dapat berupa rancangan sistem, prototipe perangkat, maupun analisis kasus teknis.',
                    'Pengalaman tersebut melatih kemampuan kolaborasi, komunikasi teknis, dan pemecahan masalah yang dibutuhkan dalam lingkungan kerja profesional.',
                ],
            ],
            [
                'slug' => 'panduan-memilih-program-studi-d3-dan-d4',
                'type' => 'Berita',
                'category' => 'Layanan PMB',
                'title' => 'Panduan Memilih Program Studi Diploma 3 dan Sarjana Terapan',
                'excerpt' => 'Langkah praktis mengenali minat bidang rekayasa maupun tata niaga serta memahami perbedaan fokus kurikulum antara jenjang D3 dan D4.',
                'image' => '/images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'Mahasiswa berdiskusi di ruang baca kampus',
                'published_at' => null,
                'body' => [
                    'Memilih program studi dimulai dari mengenali minat, latar belakang pendidikan, serta gambaran bidang kerja yang diinginkan. Calon mahasiswa dapat membandingkan kelompok bidang rekayasa dan tata niaga untuk menemukan fokus keahlian yang paling sesuai.',
                    'Jenjang Diploma 3 umumnya berorientasi pada keterampilan teknis operasional dan praktik langsung, sedangkan Sarjana Terapan mendalami perancangan sistem, analisis, dan pengelolaan yang lebih luas. Perbedaan ini menjadi bahan pertimbangan saat menentukan pilihan jenjang.',
                    'Pengunjung dapat meninjau daftar program studi pada portal ini, lalu menyampaikan pertanyaan melalui Form Minat Calon Mahasiswa untuk mendapatkan arahan awal sesuai minat yang dipilih.',
                ],
            ],
            [
                'slug' => 'menyiapkan-diri-mengikuti-proses-seleksi',
                'type' => 'Berita',
                'category' => 'Publikasi PMB',
                'title' => 'Menyiapkan Diri Mengikuti Proses Seleksi Penerimaan Mahasiswa Baru',
                'excerpt' => 'Ringkasan langkah persiapan umum sebelum mengikuti tahapan seleksi, mulai dari memetakan pilihan hingga menyiapkan dokumen pendukung.',
                'image' => '/images/fasilitas_ruang_kelas.jpg',
                'image_alt' => 'Suasana ruang kelas dan kegiatan belajar kampus',
                'published_at' => null,
                'body' => [
                    'Persiapan mengikuti seleksi penerimaan mahasiswa baru dapat dimulai lebih awal dengan memetakan minat program studi dan memahami gambaran jalur seleksi yang tersedia.',
                    'Calon mahasiswa juga disarankan menjaga kerapian data identitas dan dokumen akademik agar proses verifikasi berjalan lebih lancar saat diperlukan. Seluruh ketentuan teknis tetap mengacu pada pengumuman resmi institusi.',
                    'Informasi umum pada portal ini dapat dipakai sebagai bahan pengenalan awal sebelum membaca pengumuman resmi yang diterbitkan melalui kanal institusi.',
                ],
            ],
            [
                'slug' => 'memahami-peran-laboratorium-dan-bengkel',
                'type' => 'Berita',
                'category' => 'Fasilitas Kampus',
                'title' => 'Memahami Peran Laboratorium dan Bengkel dalam Pendidikan Vokasi',
                'excerpt' => 'Mengenal fungsi sarana praktik dalam membangun kompetensi teknis serta kesiapan mahasiswa menghadapi lingkungan industri.',
                'image' => '/images/fasilitas_lab.jpg',
                'image_alt' => 'Fasilitas laboratorium terpadu untuk praktik mahasiswa',
                'published_at' => null,
                'body' => [
                    'Laboratorium dan bengkel praktik memiliki peran sentral dalam pendidikan vokasi. Di kedua lingkungan ini, mahasiswa mengubah konsep teori menjadi keterampilan yang dapat diuji dan diterapkan langsung.',
                    'Kegiatan praktikum melatih ketelitian, keselamatan kerja, serta kemampuan membaca prosedur teknis. Pengalaman ini menjadi bekal penting saat menjalani magang atau bekerja di bidang rekayasa maupun tata niaga.',
                    'Calon mahasiswa dapat meninjau halaman Fasilitas Kampus untuk mengenali gambaran sarana pembelajaran yang tersedia di lingkungan kampus.',
                ],
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'slug' => 'alur-umum-persiapan-registrasi-akun',
                'type' => 'Pengumuman',
                'category' => 'Panduan PMB',
                'title' => 'Alur Umum Persiapan Registrasi Akun Calon Mahasiswa',
                'excerpt' => 'Penjelasan singkat mengenai tahapan awal pengisian data diri, verifikasi informasi akademik, dan pemetaan pilihan program studi.',
                'image' => '/images/berita_sosialisasi.jpg',
                'image_alt' => 'Informasi layanan penerimaan mahasiswa baru',
                'published_at' => null,
                'body' => [
                    'Sebelum mengikuti proses pendaftaran, calon mahasiswa dapat memetakan pilihan program studi dan jalur seleksi yang sesuai dengan minatnya. Langkah ini membantu mengurangi kesalahan saat pengisian data.',
                    'Siapkan informasi identitas dan data akademik yang diperlukan, lalu ikuti petunjuk registrasi yang diumumkan melalui kanal resmi institusi pada masa pendaftaran.',
                    'Konten ini merupakan gambaran umum untuk membantu persiapan awal dan bukan menggantikan ketentuan resmi yang ditetapkan institusi.',
                ],
            ],
            [
                'slug' => 'gambaran-kelengkapan-dokumen-pendukung',
                'type' => 'Pengumuman',
                'category' => 'Persiapan Berkas',
                'title' => 'Gambaran Kelengkapan Dokumen Pendukung Pendaftaran',
                'excerpt' => 'Informasi umum mengenai jenis dokumen identitas dan berkas akademik yang lazim disiapkan sebelum masa pendaftaran dibuka.',
                'image' => '/images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'Ruang baca dan layanan informasi kampus',
                'published_at' => null,
                'body' => [
                    'Penyiapan dokumen sejak awal membantu kelancaran proses administrasi saat pendaftaran dibuka. Jenis berkas yang dibutuhkan dapat berbeda pada setiap jalur seleksi dan program studi.',
                    'Calon mahasiswa disarankan memeriksa daftar dokumen yang diumumkan secara resmi, memastikan data identitas konsisten, dan menyiapkan berkas akademik dalam bentuk yang diminta.',
                    'Untuk rincian persyaratan yang berlaku, rujuk pengumuman resmi institusi pada kanal informasi PMB.',
                ],
            ],
            [
                'slug' => 'layanan-konsultasi-pemilihan-program-studi',
                'type' => 'Pengumuman',
                'category' => 'Layanan Informasi',
                'title' => 'Layanan Konsultasi Pemilihan Program Studi melalui Form Minat',
                'excerpt' => 'Calon mahasiswa dapat mengajukan pertanyaan seputar jenjang D3 dan D4 secara daring untuk mendapatkan arahan awal.',
                'image' => '/images/hero_campus_vokasi.jpg',
                'image_alt' => 'Kegiatan konsultasi dan pengenalan program studi',
                'published_at' => null,
                'body' => [
                    'Pengunjung dapat menggunakan Form Minat Calon Mahasiswa untuk menyampaikan minat program studi, jalur seleksi, serta pertanyaan tambahan seputar informasi PMB.',
                    'Pada tahap pengembangan frontend ini, formulir menampilkan alur pengisian dan pesan konfirmasi tampilan. Penyimpanan dan tindak lanjut data akan diaktifkan saat integrasi backend tersedia.',
                    'Sebelum mengisi formulir, calon mahasiswa dapat meninjau halaman Program Studi dan Jalur Seleksi sebagai bahan rujukan awal.',
                ],
            ],
            [
                'slug' => 'pembaruan-informasi-jalur-seleksi',
                'type' => 'Pengumuman',
                'category' => 'Informasi Seleksi',
                'title' => 'Pembaruan Informasi Jalur Seleksi Nasional dan Mandiri',
                'excerpt' => 'Ringkasan perbedaan jalur seleksi berbasis prestasi, tes tertulis, serta seleksi mandiri sebagai bahan pertimbangan calon pendaftar.',
                'image' => '/images/fasilitas_area_kampus.jpg',
                'image_alt' => 'Lingkungan kampus Politeknik Negeri Banjarmasin',
                'published_at' => null,
                'body' => [
                    'Setiap jalur seleksi memiliki mekanisme evaluasi yang berbeda. Pengenalan perbedaan tersebut membantu calon mahasiswa menentukan jalur yang paling sesuai dengan kondisi dan minatnya.',
                    'Halaman Jalur Seleksi pada portal ini menyajikan gambaran umum masing-masing jalur beserta langkah persiapan yang dapat dipelajari lebih awal.',
                    'Informasi teknis yang bersifat final, termasuk jadwal dan ketentuan pendaftaran, mengacu pada pengumuman resmi institusi dan panitia seleksi terkait.',
                ],
            ],
        ];
    }

    public static function allPublications(): array
    {
        return array_merge(self::news(), self::announcements());
    }

    public static function findPublication(string $slug): ?array
    {
        foreach (self::allPublications() as $publication) {
            if ($publication['slug'] === $slug) {
                return $publication;
            }
        }

        return null;
    }
}
