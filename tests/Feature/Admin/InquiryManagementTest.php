<?php

namespace Tests\Feature\Admin;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class InquiryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_inquiry_list_and_detail_with_relations(): void
    {
        $admin = User::factory()->admin()->create();
        $path = AdmissionPath::factory()->create(['name' => 'Seleksi Mandiri Poliban']);
        $program = StudyProgram::factory()->create();
        $inquiry = Inquiry::factory()
            ->forPath($path)
            ->forProgram($program)
            ->create([
                'name' => 'Calon Mahasiswa Terhubung',
                'message' => 'Pesan pertanyaan khusus.',
            ]);
        $orphan = Inquiry::factory()->create([
            'name' => 'Calon Mahasiswa Tanpa Relasi',
            'admission_path_id' => null,
            'study_program_id' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee('Data Minat Calon Mahasiswa')
            ->assertSee('Calon Mahasiswa Terhubung')
            ->assertSee('Calon Mahasiswa Tanpa Relasi')
            ->assertSee('Seleksi Mandiri Poliban');

        $this->actingAs($admin)
            ->get(route('admin.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee('Calon Mahasiswa Terhubung')
            ->assertSee($program->name)
            ->assertSee('Pesan pertanyaan khusus.');

        $this->actingAs($admin)
            ->get(route('admin.inquiries.show', $orphan))
            ->assertOk()
            ->assertSee('Calon Mahasiswa Tanpa Relasi')
            ->assertSee(route('admin.inquiries.destroy', $orphan), false)
            ->assertDontSee('<x-admin.delete-form', false);
    }

    public function test_inquiry_index_supports_search_status_path_filter_and_pagination(): void
    {
        $admin = User::factory()->admin()->create();
        $path = AdmissionPath::factory()->create(['slug' => 'snbp']);
        $otherPath = AdmissionPath::factory()->create(['slug' => 'snbt']);

        Inquiry::factory()->count(10)->create([
            'status' => Inquiry::STATUS_DIPROSES,
            'email' => 'diproses@example.com',
        ]);
        $target = Inquiry::factory()->forPath($path)->create([
            'name' => 'Nama Unik Pencarian',
            'email' => 'namaunik@example.com',
            'whatsapp' => '081234567890',
            'school_name' => 'SMK Negeri Unik',
            'status' => Inquiry::STATUS_BARU,
        ]);
        Inquiry::factory()->forPath($otherPath)->create([
            'name' => 'Peminat Jalur SNBT',
            'status' => Inquiry::STATUS_BARU,
        ]);

        foreach (['Nama Unik Pencarian', 'namaunik@example.com', '081234567890', 'SMK Negeri Unik'] as $needle) {
            $this->actingAs($admin)
                ->get(route('admin.inquiries.index', ['q' => $needle]))
                ->assertOk()
                ->assertSee('Nama Unik Pencarian');
        }

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['status' => Inquiry::STATUS_BARU]))
            ->assertOk()
            ->assertSee('Nama Unik Pencarian')
            ->assertDontSee('diproses@example.com');

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['path' => 'snbp', 'status' => Inquiry::STATUS_BARU]))
            ->assertOk()
            ->assertSee('Nama Unik Pencarian');

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['path' => 'snbt']))
            ->assertOk()
            ->assertDontSee('Nama Unik Pencarian');

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');

        $this->assertSame($target->id, Inquiry::query()->where('email', 'namaunik@example.com')->firstOrFail()->id);
    }

    public function test_admin_can_update_inquiry_status_with_valid_and_invalid_values(): void
    {
        $admin = User::factory()->admin()->create();
        $inquiry = Inquiry::factory()->create(['status' => Inquiry::STATUS_BARU]);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.edit', $inquiry))
            ->assertOk()
            ->assertSee('Ubah Status Data Minat');

        foreach ([Inquiry::STATUS_DIPROSES, Inquiry::STATUS_SELESAI, Inquiry::STATUS_BARU] as $status) {
            $this->actingAs($admin)
                ->put(route('admin.inquiries.update', $inquiry), ['status' => $status])
                ->assertRedirect(route('admin.inquiries.index'));

            $this->assertSame($status, $inquiry->refresh()->status);
        }

        $this->actingAs($admin)
            ->put(route('admin.inquiries.update', $inquiry), ['status' => 'tidak-valid'])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->put(route('admin.inquiries.update', $inquiry), [])
            ->assertSessionHasErrors('status');

        $this->assertSame(Inquiry::STATUS_BARU, $inquiry->refresh()->status);
    }

    public function test_admin_can_delete_inquiry(): void
    {
        $admin = User::factory()->admin()->create();
        $inquiry = Inquiry::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.inquiries.index'));

        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }

    public function test_no_public_or_admin_store_endpoint_for_inquiries_exists(): void
    {
        $this->assertFalse(Route::has('admin.inquiries.create'));
        $this->assertFalse(Route::has('admin.inquiries.store'));
        $this->assertFalse(Route::has('public.inquiries.store'));
    }

    public function test_editor_gets_forbidden_and_guest_redirected_on_all_inquiry_routes(): void
    {
        $inquiry = Inquiry::factory()->create();
        $editor = User::factory()->editor()->create();

        $requests = [
            ['get', route('admin.inquiries.index')],
            ['get', route('admin.inquiries.show', $inquiry)],
            ['get', route('admin.inquiries.edit', $inquiry)],
            ['put', route('admin.inquiries.update', $inquiry)],
            ['delete', route('admin.inquiries.destroy', $inquiry)],
        ];

        foreach ($requests as [$method, $url]) {
            $this->actingAs($editor)->{$method}($url)->assertForbidden();
            auth()->logout();
            $this->{$method}($url)->assertRedirect(route('login'));
        }

        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id]);
    }
}
