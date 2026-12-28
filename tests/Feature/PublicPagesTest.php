<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Support\PublicContentPresenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createPublishedStudyPrograms();
        $this->createPublishedAdmissionPaths();
        $this->createPublishedNews();
        $this->createPublishedAnnouncements();
        $this->createPublishedFacilities();
    }

    /**
     * Data uji yang merepresentasikan 21 program studi published pada database.
     */
    private function createPublishedStudyPrograms(): void
    {
        $programs = [
            ['Teknik Rekayasa Konstruksi Jalan dan Jembatan', 'teknik-rekayasa-konstruksi-jalan-dan-jembatan', 'D4', 'Rekayasa', 1],
            ['Teknologi Rekayasa Geomatika dan Survei', 'teknologi-rekayasa-geomatika-dan-survei', 'D4', 'Rekayasa', 2],
            ['Teknik Bangunan Rawa', 'teknik-bangunan-rawa', 'D4', 'Rekayasa', 3],
            ['Teknik Sipil', 'd3-teknik-sipil', 'D3', 'Rekayasa', 4],
            ['Teknik Pertambangan', 'teknik-pertambangan', 'D3', 'Rekayasa', 5],
            ['Teknologi Rekayasa Otomasi', 'd4-teknologi-rekayasa-otomasi', 'D4', 'Rekayasa', 6],
            ['Sistem Informasi Kota Cerdas', 'sistem-informasi-kota-cerdas', 'D4', 'Rekayasa', 7],
            ['Teknologi Rekayasa Pembangkit Energi', 'teknologi-rekayasa-pembangkit-energi', 'D4', 'Rekayasa', 8],
            ['Teknik Listrik', 'teknik-listrik', 'D3', 'Rekayasa', 9],
            ['Elektronika', 'elektronika', 'D3', 'Rekayasa', 10],
            ['Teknik Informatika', 'd3-teknik-informatika', 'D3', 'Rekayasa', 11],
            ['Teknologi Rekayasa Pemeliharaan Alat Berat', 'teknologi-rekayasa-pemeliharaan-alat-berat', 'D4', 'Rekayasa', 12],
            ['Teknologi Rekayasa Otomotif', 'teknologi-rekayasa-otomotif', 'D4', 'Rekayasa', 13],
            ['Teknik Mesin', 'd3-teknik-mesin', 'D3', 'Rekayasa', 14],
            ['Alat Berat', 'd3-alat-berat', 'D3', 'Rekayasa', 15],
            ['Bisnis Digital', 'bisnis-digital', 'D4', 'Tata Niaga', 16],
            ['Administrasi Bisnis', 'd3-administrasi-bisnis', 'D3', 'Tata Niaga', 17],
            ['Sistem Informasi', 'sistem-informasi', 'D3', 'Tata Niaga', 18],
            ['Akuntansi Lembaga Keuangan Syariah', 'd4-akuntansi-syariah', 'D4', 'Tata Niaga', 19],
            ['Sistem Informasi Akuntansi', 'sistem-informasi-akuntansi', 'D3', 'Tata Niaga', 20],
            ['Akuntansi', 'akuntansi', 'D3', 'Tata Niaga', 21],
        ];

        foreach ($programs as [$name, $slug, $degree, $field, $sortOrder]) {
            StudyProgram::factory()->create([
                'name' => $name,
                'slug' => $slug,
                'degree' => $degree,
                'field' => $field,
                'sort_order' => $sortOrder,
                'image_path' => '/images/prodi_sipil.jpg',
                'is_published' => true,
            ]);
        }
    }

    private function createPublishedAdmissionPaths(): void
    {
        $paths = [
            ['snbp', 'Seleksi Nasional Berdasarkan Prestasi', 'SNBP', 'Jalur Prestasi', 'Penelusuran Nilai Rapor & Prestasi Akademik', 1],
            ['snbt', 'Seleksi Nasional Berdasarkan Tes', 'SNBT', 'Jalur Tes', 'Ujian Tulis Berbasis Komputer (UTBK)', 2],
            ['mandiri', 'Seleksi Mandiri Poliban', 'MANDIRI', 'Seleksi Lokal', 'Ujian Lokal & Portofolio Vokasi', 3],
        ];

        foreach ($paths as [$slug, $name, $code, $badge, $subtitle, $sortOrder]) {
            AdmissionPath::create([
                'name' => $name,
                'slug' => $slug,
                'code' => $code,
                'badge' => $badge,
                'subtitle' => $subtitle,
                'summary' => 'Ringkasan jalur seleksi '.$code.' untuk calon mahasiswa Poliban.',
                'description' => 'Gambaran mekanisme dan persiapan jalur '.$code.'.',
                'level' => 'Jenjang D3 & D4',
                'requirements' => ['Menyiapkan data akademik sesuai ketentuan.', 'Memeriksa pilihan program studi.'],
                'stages' => ['Pengenalan jalur dan pemetaan minat', 'Pendaftaran dan evaluasi', 'Pengumuman hasil'],
                'is_published' => true,
                'sort_order' => $sortOrder,
            ]);
        }

        AdmissionPath::create([
            'name' => 'Jalur Seleksi Draft',
            'slug' => 'jalur-draft',
            'code' => 'DRAFT',
            'is_published' => false,
            'sort_order' => 4,
        ]);
    }

    private function createPublishedNews(): void
    {
        $items = [
            ['mengenal-pendidikan-vokasi-dan-ragam-jalur-seleksi', 'Mengenal Pendidikan Vokasi dan Ragam Jalur Seleksi bagi Calon Mahasiswa Baru', 'Sosialisasi Vokasi', 10],
            ['peran-kemitraan-industri-dalam-pembelajaran-praktik', 'Peran Kemitraan Industri dalam Pembelajaran Praktik Pendidikan Vokasi', 'Kemitraan Industri', 9],
            ['pembelajaran-berbasis-proyek-dan-karya-terapan', 'Pembelajaran Berbasis Proyek dan Pengembangan Karya Terapan Mahasiswa', 'Kegiatan Kampus', 8],
            ['panduan-memilih-program-studi-d3-dan-d4', 'Panduan Memilih Program Studi Diploma 3 dan Sarjana Terapan', 'Layanan PMB', 7],
            ['menyiapkan-diri-mengikuti-proses-seleksi', 'Menyiapkan Diri Mengikuti Proses Seleksi Penerimaan Mahasiswa Baru', 'Publikasi PMB', 6],
            ['memahami-peran-laboratorium-dan-bengkel', 'Memahami Peran Laboratorium dan Bengkel dalam Pendidikan Vokasi', 'Fasilitas Kampus', 5],
        ];

        foreach ($items as [$slug, $title, $category, $daysAgo]) {
            News::create([
                'title' => $title,
                'slug' => $slug,
                'category' => $category,
                'excerpt' => 'Ringkasan informasi '.$category.' bagi calon mahasiswa.',
                'body' => ['Paragraf pertama '.$title.'.', 'Paragraf kedua '.$category.'.'],
                'image_path' => '/images/berita_sosialisasi.jpg',
                'image_alt' => 'Ilustrasi '.$category,
                'is_published' => true,
                'published_at' => now()->subDays($daysAgo),
            ]);
        }

        News::create([
            'title' => 'Berita Draft Tidak Terbit',
            'slug' => 'berita-draft-tidak-terbit',
            'category' => 'Draft',
            'excerpt' => 'Konten draft.',
            'body' => ['Isi draft.'],
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    private function createPublishedAnnouncements(): void
    {
        $items = [
            ['alur-umum-persiapan-registrasi-akun', 'Alur Umum Persiapan Registrasi Akun Calon Mahasiswa', 'Panduan PMB', 4],
            ['gambaran-kelengkapan-dokumen-pendukung', 'Gambaran Kelengkapan Dokumen Pendukung Pendaftaran', 'Persiapan Berkas', 3],
            ['layanan-konsultasi-pemilihan-program-studi', 'Layanan Konsultasi Pemilihan Program Studi melalui Form Minat', 'Layanan Informasi', 2],
            ['pembaruan-informasi-jalur-seleksi', 'Pembaruan Informasi Jalur Seleksi Nasional dan Mandiri', 'Informasi Seleksi', 1],
        ];

        foreach ($items as [$slug, $title, $category, $daysAgo]) {
            Announcement::create([
                'title' => $title,
                'slug' => $slug,
                'category' => $category,
                'excerpt' => 'Pengumuman '.$category.' untuk calon mahasiswa.',
                'body' => ['Paragraf pengumuman '.$title.'.'],
                'image_path' => '/images/hero_campus_vokasi.jpg',
                'image_alt' => 'Ilustrasi '.$category,
                'is_published' => true,
                'published_at' => now()->subDays($daysAgo),
            ]);
        }

        Announcement::create([
            'title' => 'Pengumuman Draft Tidak Terbit',
            'slug' => 'pengumuman-draft-tidak-terbit',
            'category' => 'Draft',
            'excerpt' => 'Konten draft.',
            'body' => ['Isi draft.'],
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    private function createPublishedFacilities(): void
    {
        $items = [
            ['Laboratorium Terpadu', 'Fasilitas Utama', 'Sarana Akademik', true, 1],
            ['Ruang Praktik & Bengkel', 'Praktik Vokasi', 'Sarana Praktik', true, 2],
            ['Ruang Kelas', 'Perkuliahan Teori', 'Sarana Belajar', false, 3],
            ['Perpustakaan', 'Referensi & Literasi', 'Sarana Belajar', false, 4],
            ['Fasilitas Komputer', 'Teknologi Informasi', 'Sarana Digital', false, 5],
            ['Area Kampus', 'Lingkungan Terbuka', 'Sarana Penunjang', false, 6],
        ];

        foreach ($items as [$name, $category, $field, $featured, $sortOrder]) {
            Facility::create([
                'name' => $name,
                'slug' => \Illuminate\Support\Str::slug($name),
                'category' => $category,
                'description' => 'Keterangan fasilitas '.$name.' untuk mendukung pembelajaran vokasi.',
                'image_path' => '/images/fasilitas_lab.jpg',
                'image_alt' => 'Ilustrasi '.$name,
                'is_published' => true,
                'is_featured' => $featured,
                'sort_order' => $sortOrder,
            ]);
        }

        Facility::create([
            'name' => 'Fasilitas Draft',
            'slug' => 'fasilitas-draft',
            'category' => 'Draft',
            'description' => 'Fasilitas draft.',
            'is_published' => false,
            'is_featured' => false,
            'sort_order' => 7,
        ]);
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_render_successfully(string $path, string $expectedText): void
    {
        $response = $this->get($path);

        $response->assertOk()
            ->assertSee($expectedText)
            ->assertSee('PMB Poliban')
            ->assertSee('Navigasi Utama');
    }

    public static function publicPages(): array
    {
        return [
            'beranda' => ['/', 'Penerimaan Mahasiswa Baru Politeknik Negeri Banjarmasin'],
            'profil' => ['/profil', 'Visi dan Misi'],
            'jalur seleksi' => ['/jalur-seleksi', 'Seleksi Nasional Berdasarkan Prestasi'],
            'program studi' => ['/program-studi', 'Program Studi Jenjang D3'],
            'fasilitas' => ['/fasilitas', 'Laboratorium Terpadu'],
            'berita dan pengumuman' => ['/berita', 'Berita dan Pengumuman'],
            'detail berita' => ['/berita/mengenal-pendidikan-vokasi-dan-ragam-jalur-seleksi', 'Mengenal Pendidikan Vokasi'],
            'form minat' => ['/form-minat', 'Data Minat Calon Mahasiswa'],
        ];
    }

    public function test_all_navigation_links_point_to_existing_public_routes(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach ([
            route('public.home'),
            route('public.profil'),
            route('public.jalur-seleksi'),
            route('public.program-studi'),
            route('public.fasilitas'),
            route('public.berita'),
            route('public.form-minat'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get('/berita/slug-yang-tidak-tersedia')->assertNotFound();
    }

    public function test_news_archive_supports_filter_and_pagination(): void
    {
        $this->get('/berita?tipe=pengumuman')->assertOk()->assertSee('Pengumuman Terbaru');
        $this->get('/berita?q=kemitraan')->assertOk()->assertSee('Peran Kemitraan Industri');
        $this->get('/berita?halaman=2')->assertOk()->assertSee('halaman 2 dari');
    }

    public function test_form_minat_prefills_program_and_path_from_query(): void
    {
        $this->get('/form-minat?prodi=d3-teknik-sipil&jalur=snbp')
            ->assertOk()
            ->assertSeeHtml('x-data="formMinat(')
            ->assertSeeHtml('aria-label="Breadcrumb"')
            ->assertSeeHtml("Alpine.data('formMinat'")
            ->assertSee('d3-teknik-sipil')
            ->assertSee('snbp');
    }

    public function test_public_pages_do_not_display_forbidden_sample_labels(): void
    {
        foreach (array_column(self::publicPages(), 0) as $path) {
            $content = $this->get($path)->assertOk()->getContent();

            $this->assertDoesNotMatchRegularExpression('/\b(Contoh|Dummy|Sample)\b/i', $content, "Label terlarang ditemukan pada {$path}");
        }
    }

    public function test_program_studi_page_displays_all_published_programs_in_sort_order(): void
    {
        StudyProgram::factory()->create([
            'name' => 'Program Studi Nonaktif',
            'slug' => 'program-studi-nonaktif',
            'degree' => StudyProgram::DEGREE_D3,
            'is_published' => false,
            'sort_order' => 0,
        ]);

        $response = $this->get('/program-studi')->assertOk();

        foreach (StudyProgram::published()->orderBy('sort_order')->get() as $program) {
            $response->assertSee($program->name);
            $response->assertSee('?prodi='.$program->slug);
        }

        $response->assertDontSee('Program Studi Nonaktif')
            ->assertDontSee('d4-teknik-informatika');

        $content = $response->getContent();
        $this->assertLessThan(
            strpos($content, 'Teknik Pertambangan'),
            strpos($content, 'Teknik Sipil'),
            'Urutan D3 harus mengikuti sort_order.'
        );
    }

    public function test_form_minat_options_match_published_program_slugs(): void
    {
        StudyProgram::factory()->create([
            'name' => 'Program Studi Nonaktif',
            'slug' => 'program-studi-nonaktif',
            'degree' => StudyProgram::DEGREE_D3,
            'is_published' => false,
            'sort_order' => 0,
        ]);

        $response = $this->get('/form-minat?prodi=teknik-pertambangan')->assertOk();

        foreach (StudyProgram::published()->orderBy('sort_order')->get() as $program) {
            $response->assertSeeHtml('<option value="'.$program->slug.'"');
        }

        $response->assertSeeHtml('teknik-pertambangan')
            ->assertDontSeeHtml('<option value="program-studi-nonaktif"')
            ->assertDontSeeHtml('<option value="d4-teknik-informatika"')
            ->assertSeeHtml('<option value="d3-teknik-informatika"')
            ->assertSee('D3 Teknik Informatika');
    }

    public function test_home_displays_published_programs_by_sort_order(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Teknik Rekayasa Konstruksi Jalan dan Jembatan')
            ->assertSee('Teknologi Rekayasa Geomatika dan Survei')
            ->assertSee('Teknik Bangunan Rawa')
            ->assertDontSee('d4-teknik-informatika');
    }

    public function test_unpublished_content_is_hidden_from_public_pages_and_detail_routes(): void
    {
        foreach ([
            '/',
            '/jalur-seleksi',
            '/fasilitas',
            '/berita',
            '/form-minat',
        ] as $path) {
            $this->get($path)->assertOk()
                ->assertDontSee('Jalur Seleksi Draft')
                ->assertDontSee('Fasilitas Draft')
                ->assertDontSee('Berita Draft Tidak Terbit')
                ->assertDontSee('Pengumuman Draft Tidak Terbit');
        }

        $this->get('/berita/berita-draft-tidak-terbit')->assertNotFound();
        $this->get('/berita/pengumuman-draft-tidak-terbit')->assertNotFound();
        $this->get('/berita/mengenal-pendidikan-vokasi-dan-ragam-jalur-seleksi')->assertOk();
    }

    public function test_berita_detail_uses_type_from_source_table_and_normalizes_body(): void
    {
        $this->get('/berita/mengenal-pendidikan-vokasi-dan-ragam-jalur-seleksi')
            ->assertOk()
            ->assertSee('Berita · Sosialisasi Vokasi')
            ->assertSee('Paragraf pertama Mengenal Pendidikan Vokasi');

        $this->get('/berita/pembaruan-informasi-jalur-seleksi')
            ->assertOk()
            ->assertSee('Pengumuman · Informasi Seleksi')
            ->assertSee('Paragraf pengumuman Pembaruan Informasi Jalur Seleksi');

        News::create([
            'title' => 'Berita Tubuh HTML',
            'slug' => 'berita-tubuh-html',
            'category' => 'Publikasi PMB',
            'excerpt' => 'Uji normalisasi body HTML.',
            'body' => '<p>Paragraf satu dari HTML.</p><p>Paragraf dua dari HTML.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get('/berita/berita-tubuh-html')
            ->assertOk()
            ->assertSee('Paragraf satu dari HTML.')
            ->assertSee('Paragraf dua dari HTML.')
            ->assertDontSee('<p>Paragraf satu', false);
    }

    public function test_jalur_seleksi_count_and_labels_follow_published_database(): void
    {
        $this->get('/jalur-seleksi')
            ->assertOk()
            ->assertSee('03 JALUR')
            ->assertSee('SNBP, SNBT &amp; MANDIRI', false)
            ->assertSee('Penelusuran Nilai Rapor &amp; Prestasi Akademik', false)
            ->assertSee('Gambaran mekanisme dan persiapan jalur SNBP.');

        AdmissionPath::create([
            'name' => 'Seleksi Tambahan',
            'slug' => 'seleksi-tambahan',
            'code' => 'TAMBAHAN',
            'is_published' => true,
            'sort_order' => 5,
        ]);

        $this->get('/jalur-seleksi')
            ->assertOk()
            ->assertSee('04 JALUR')
            ->assertSee('SNBP, SNBT, MANDIRI &amp; TAMBAHAN', false);
    }

    public function test_fasilitas_modal_payload_derives_field_and_detail_from_category_and_description(): void
    {
        $response = $this->get('/fasilitas')->assertOk();

        $response->assertSee('Fasilitas Utama')
            ->assertSee('Keterangan fasilitas Laboratorium Terpadu');

        $content = $response->getContent();
        $this->assertStringContainsString('\\u0022field\\u0022:\\u0022Fasilitas Utama\\u0022', $content);
        $this->assertStringContainsString('\\u0022detail\\u0022:\\u0022Keterangan fasilitas Laboratorium Terpadu', $content);
        $this->assertStringContainsString('\\u0022featured\\u0022:true', $content);
    }

    public function test_form_minat_path_options_match_published_admission_paths(): void
    {
        $response = $this->get('/form-minat?jalur=mandiri')->assertOk();

        foreach (AdmissionPath::published()->orderBy('sort_order')->get() as $path) {
            $response->assertSeeHtml('<option value="'.$path->slug.'"');
            $response->assertSee($path->name);
        }

        $response->assertDontSeeHtml('<option value="jalur-draft"')
            ->assertSeeHtml('<option value="konsultasi"');

        $this->get('/form-minat?jalur=jalur-draft')
            ->assertOk()
            ->assertDontSeeHtml('"jalur_seleksi":"jalur-draft"', false);
    }

    public function test_presenter_normalizes_paths_and_publications_consistently(): void
    {
        $paths = PublicContentPresenter::admissionPaths(AdmissionPath::published()->orderBy('sort_order')->get());

        $this->assertSame(['terracotta', 'beige', 'soft'], array_column($paths, 'badge_style'));
        $this->assertSame('Seleksi Nasional Berdasarkan Prestasi', $paths[0]['title']);
        $this->assertSame('Gambaran mekanisme dan persiapan jalur SNBP.', $paths[0]['overview']);

        $facilities = PublicContentPresenter::facilities(Facility::published()->orderBy('sort_order')->get());

        $this->assertSame('Fasilitas Utama', $facilities[0]['field']);
        $this->assertSame($facilities[0]['description'], $facilities[0]['detail']);

        $news = PublicContentPresenter::news(News::published()->orderByDesc('published_at')->limit(1)->get());

        $this->assertSame('Berita', $news[0]['type']);
    }

    public function test_public_pages_render_safe_empty_states_when_no_content_is_published(): void
    {
        AdmissionPath::query()->delete();
        News::query()->delete();
        Announcement::query()->delete();
        Facility::query()->delete();
        StudyProgram::query()->delete();

        $this->get('/')->assertOk()
            ->assertSee('Belum ada berita terbit')
            ->assertDontSee('Baca Selengkapnya');

        $this->get('/berita')->assertOk()
            ->assertSee('Belum ada berita terbit')
            ->assertSee('Informasi tidak ditemukan');

        $this->get('/jalur-seleksi')->assertOk()
            ->assertSee('00 JALUR')
            ->assertSee('Belum ada jalur dipublikasikan');

        $this->get('/fasilitas')->assertOk()->assertSee('Daftar Fasilitas Akademik &amp; Kampus', false);

        $this->get('/program-studi')->assertOk()->assertSee('Program Studi Jenjang D3');

        $this->get('/form-minat')->assertOk()
            ->assertSeeHtml('<option value="konsultasi"')
            ->assertDontSeeHtml('<option value="snbp"');
    }
}
