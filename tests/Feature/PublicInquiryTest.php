<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PublicInquiryTest extends TestCase
{
    use RefreshDatabase;

    private function publishedStudyProgram(): StudyProgram
    {
        return StudyProgram::factory()->create([
            'slug' => 'd3-teknik-sipil',
            'name' => 'Teknik Sipil',
            'degree' => StudyProgram::DEGREE_D3,
            'is_published' => true,
        ]);
    }

    private function publishedAdmissionPath(): AdmissionPath
    {
        return AdmissionPath::factory()->create([
            'slug' => 'snbp',
            'name' => 'Seleksi Nasional Berdasarkan Prestasi',
            'code' => 'SNBP',
            'is_published' => true,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function validPayload(StudyProgram $program, AdmissionPath $path): array
    {
        return [
            'nama_lengkap' => 'Ahmad Fauzi Nugroho',
            'email' => 'ahmad.fauzi@example.com',
            'whatsapp' => '081234567890',
            'asal_sekolah' => 'SMK Negeri 1 Banjarmasin',
            'program_studi' => $program->slug,
            'jalur_seleksi' => $path->slug,
            'pesan' => 'Ingin mengetahui informasi jadwal pendaftaran.',
        ];
    }

    public function test_form_minat_page_can_be_accessed_with_post_form_and_csrf(): void
    {
        $response = $this->get('/form-minat');

        $response->assertOk()
            ->assertSee('Data Minat Calon Mahasiswa')
            ->assertSeeHtml('x-data="formMinat(')
            ->assertSeeHtml("Alpine.data('formMinat'")
            ->assertSeeHtml('method="POST"')
            ->assertSeeHtml('action="'.route('public.form-minat.store').'"', false)
            ->assertSeeHtml('name="_token"', false)
            ->assertSeeHtml(csrf_token(), false);
    }

    public function test_valid_submission_stores_one_inquiry_with_default_status(): void
    {
        $program = $this->publishedStudyProgram();
        $path = $this->publishedAdmissionPath();

        $this->post(route('public.form-minat.store'), $this->validPayload($program, $path))
            ->assertRedirect(route('public.form-minat'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('inquiries', 1);
        $this->assertDatabaseHas('inquiries', [
            'name' => 'Ahmad Fauzi Nugroho',
            'email' => 'ahmad.fauzi@example.com',
            'whatsapp' => '081234567890',
            'school_name' => 'SMK Negeri 1 Banjarmasin',
            'study_program' => 'd3-teknik-sipil',
            'admission_path' => 'snbp',
            'message' => 'Ingin mengetahui informasi jadwal pendaftaran.',
            'status' => Inquiry::STATUS_BARU,
        ]);
    }

    public function test_valid_submission_maps_study_program_and_admission_path_foreign_keys(): void
    {
        $program = $this->publishedStudyProgram();
        $path = $this->publishedAdmissionPath();

        $this->post(route('public.form-minat.store'), $this->validPayload($program, $path))
            ->assertRedirect(route('public.form-minat'));

        $inquiry = Inquiry::query()->firstOrFail();

        $this->assertSame($program->id, $inquiry->study_program_id);
        $this->assertSame($path->id, $inquiry->admission_path_id);
        $this->assertTrue($inquiry->studyProgram->is($program));
        $this->assertTrue($inquiry->admissionPath->is($path));
        $this->assertDatabaseCount('study_programs', 1);
        $this->assertDatabaseCount('admission_paths', 1);
    }

    public function test_konsultasi_option_can_be_submitted_without_admission_path_id(): void
    {
        $program = $this->publishedStudyProgram();
        $payload = $this->validPayload($program, $this->publishedAdmissionPath());
        $payload['jalur_seleksi'] = 'konsultasi';

        $this->post(route('public.form-minat.store'), $payload)
            ->assertRedirect(route('public.form-minat'));

        $this->assertDatabaseCount('inquiries', 1);
        $this->assertDatabaseHas('inquiries', [
            'admission_path' => 'konsultasi',
            'admission_path_id' => null,
            'study_program_id' => $program->id,
            'status' => Inquiry::STATUS_BARU,
        ]);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $program = $this->publishedStudyProgram();
        $path = $this->publishedAdmissionPath();
        $payload = $this->validPayload($program, $path);
        $payload['email'] = 'bukan-email';

        $this->post(route('public.form-minat.store'), $payload)
            ->assertRedirect(route('public.form-minat'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_empty_required_fields_are_rejected(): void
    {
        $this->post(route('public.form-minat.store'), [
            'nama_lengkap' => '',
            'email' => '',
            'whatsapp' => '',
            'asal_sekolah' => '',
            'program_studi' => '',
            'jalur_seleksi' => '',
            'pesan' => '',
        ])
            ->assertRedirect(route('public.form-minat'))
            ->assertSessionHasErrors([
                'nama_lengkap',
                'email',
                'whatsapp',
                'asal_sekolah',
                'program_studi',
                'jalur_seleksi',
            ]);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_invalid_relations_and_raw_relation_ids_are_rejected(): void
    {
        $program = $this->publishedStudyProgram();
        $path = $this->publishedAdmissionPath();
        $unpublishedProgram = StudyProgram::factory()->create([
            'slug' => 'd4-tersembunyi',
            'is_published' => false,
        ]);
        $unpublishedPath = AdmissionPath::factory()->unpublished()->create(['slug' => 'jalur-tersembunyi']);

        $payload = $this->validPayload($program, $path);
        $payload['program_studi'] = 'program-studi-tidak-tersedia';
        $payload['jalur_seleksi'] = 'jalur-tidak-tersedia';

        $this->post(route('public.form-minat.store'), $payload)
            ->assertSessionHasErrors(['program_studi', 'jalur_seleksi']);

        $payload['program_studi'] = $unpublishedProgram->slug;
        $payload['jalur_seleksi'] = $unpublishedPath->slug;

        $this->post(route('public.form-minat.store'), $payload)
            ->assertSessionHasErrors(['program_studi', 'jalur_seleksi']);

        $payload['program_studi'] = (string) $program->id;
        $payload['jalur_seleksi'] = (string) $path->id;

        $this->post(route('public.form-minat.store'), $payload)
            ->assertSessionHasErrors(['program_studi', 'jalur_seleksi']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_success_message_appears_only_after_successful_save(): void
    {
        $this->get('/form-minat')
            ->assertOk()
            ->assertDontSee('Form Minat Berhasil Dikirim');

        $program = $this->publishedStudyProgram();
        $path = $this->publishedAdmissionPath();
        $invalidPayload = $this->validPayload($program, $path);
        $invalidPayload['email'] = 'tidak-valid';

        $this->followingRedirects()
            ->post(route('public.form-minat.store'), $invalidPayload)
            ->assertOk()
            ->assertSee('Mohon periksa kembali isian Anda:')
            ->assertDontSee('Form Minat Berhasil Dikirim');

        $this->assertDatabaseCount('inquiries', 0);

        $this->followingRedirects()
            ->post(route('public.form-minat.store'), $this->validPayload($program, $path))
            ->assertOk()
            ->assertSee('Form Minat Berhasil Dikirim')
            ->assertSee('berhasil dikirim dan tersimpan')
            ->assertDontSee('belum terhubung ke penyimpanan data');

        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_validation_failure_keeps_old_input_and_shows_errors_near_fields(): void
    {
        $program = $this->publishedStudyProgram();
        $path = $this->publishedAdmissionPath();
        $payload = $this->validPayload($program, $path);
        $payload['email'] = 'salah';

        $response = $this->followingRedirects()
            ->post(route('public.form-minat.store'), $payload)
            ->assertOk()
            ->assertSee('name="nama_lengkap"', false)
            ->assertSee('value="Ahmad Fauzi Nugroho"', false)
            ->assertSee('value="081234567890"', false)
            ->assertSee('selected', false)
            ->assertSee('Masukkan alamat email yang valid.');

        $this->assertStringContainsString('>Ingin mengetahui informasi jadwal pendaftaran.</textarea>', $response->getContent());
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_route_uses_post_public_group_csrf_and_does_not_expose_admin_store(): void
    {
        $route = Route::getRoutes()->getByName('public.form-minat.store');

        $this->assertNotNull($route);
        $this->assertContains('POST', $route->methods());
        $this->assertNotContains('GET', $route->methods());
        $this->assertStringStartsWith('public.', $route->getName());
        $this->assertContains('web', $route->gatherMiddleware());
        $this->assertFalse(Route::has('public.inquiries.store'));
        $this->assertFalse(Route::has('admin.inquiries.store'));
        $this->assertFalse(Route::has('admin.inquiries.create'));

        $this->post('/admin/inquiries', ['status' => Inquiry::STATUS_BARU])
            ->assertStatus(405);

        $this->assertDatabaseCount('inquiries', 0);
    }
}
