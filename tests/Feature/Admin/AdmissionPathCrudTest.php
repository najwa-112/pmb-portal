<?php

namespace Tests\Feature\Admin;

use App\Models\AdmissionPath;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdmissionPathCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_admission_path_list_and_detail(): void
    {
        $admin = User::factory()->admin()->create();
        $path = AdmissionPath::factory()->create([
            'name' => 'Seleksi Mandiri Poliban',
            'requirements' => ['Menyiapkan rapor', 'Menyiapkan identitas'],
            'stages' => ['Registrasi', 'Ujian lokal'],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index'))
            ->assertOk()
            ->assertSee('Jalur Seleksi')
            ->assertSee('Seleksi Mandiri Poliban');

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.show', $path))
            ->assertOk()
            ->assertSee('Seleksi Mandiri Poliban')
            ->assertSee('Menyiapkan rapor')
            ->assertSee('Ujian lokal')
            ->assertSee(route('admin.admission-paths.destroy', $path), false)
            ->assertDontSee('<x-admin.delete-form', false);
    }

    public function test_admin_can_create_edit_and_delete_admission_path(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.create'))
            ->assertOk()
            ->assertSee('Tambah Jalur Seleksi');

        $this->actingAs($admin)->post(route('admin.admission-paths.store'), [
            'name' => 'Seleksi Nasional Berdasarkan Prestasi',
            'code' => 'SNBP',
            'badge' => 'Jalur Prestasi',
            'subtitle' => 'Penelusuran Nilai Rapor',
            'summary' => 'Jalur tanpa tes tulis.',
            'description' => 'Informasi lengkap jalur prestasi.',
            'level' => 'Jenjang D3 & D4',
            'requirements' => "Menyiapkan data akademik\nMemastikan data sekolah valid",
            'stages' => json_encode(['Pengenalan jalur', 'Pendaftaran']),
            'is_published' => '1',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.admission-paths.index'));

        $path = AdmissionPath::query()->firstOrFail();
        $this->assertSame('seleksi-nasional-berdasarkan-prestasi', $path->slug);
        $this->assertSame(['Menyiapkan data akademik', 'Memastikan data sekolah valid'], $path->requirements);
        $this->assertSame(['Pengenalan jalur', 'Pendaftaran'], $path->stages);
        $this->assertTrue($path->is_published);
        $this->assertSame(3, $path->sort_order);

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.edit', $path))
            ->assertOk()
            ->assertSee('Edit Jalur Seleksi');

        $this->actingAs($admin)->put(route('admin.admission-paths.update', $path), [
            'name' => 'Seleksi Mandiri Revisi',
            'slug' => $path->slug,
            'code' => 'MANDIRI',
            'requirements' => ['Satu persyaratan revisi'],
            'stages' => "Tahap revisi satu\nTahap revisi dua",
            'is_published' => '0',
            'sort_order' => 7,
        ])->assertRedirect(route('admin.admission-paths.index'));

        $path->refresh();
        $this->assertSame('Seleksi Mandiri Revisi', $path->name);
        $this->assertSame(['Satu persyaratan revisi'], $path->requirements);
        $this->assertSame(['Tahap revisi satu', 'Tahap revisi dua'], $path->stages);
        $this->assertFalse($path->is_published);
        $this->assertSame(7, $path->sort_order);

        $this->actingAs($admin)
            ->delete(route('admin.admission-paths.destroy', $path))
            ->assertRedirect(route('admin.admission-paths.index'));

        $this->assertDatabaseMissing('admission_paths', ['id' => $path->id]);
    }

    public function test_admission_path_store_validates_required_fields_and_limits(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.admission-paths.store'), [])
            ->assertSessionHasErrors('name');

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.admission-paths.store'), [
                'name' => 'Jalur Uji',
                'sort_order' => 70000,
                'code' => str_repeat('A', 60),
            ])->assertSessionHasErrors(['sort_order', 'code']);
    }

    public function test_admission_path_duplicate_slug_is_rejected_and_blank_slug_is_unique(): void
    {
        $admin = User::factory()->admin()->create();
        AdmissionPath::factory()->create([
            'name' => 'Jalur Utama',
            'slug' => 'jalur-utama',
        ]);

        $this->actingAs($admin)->post(route('admin.admission-paths.store'), [
            'name' => 'Jalur Duplikat',
            'slug' => 'jalur-utama',
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post(route('admin.admission-paths.store'), [
            'name' => 'Jalur Utama',
            'slug' => '',
        ])->assertRedirect(route('admin.admission-paths.index'));

        $this->assertSame('jalur-utama-2', AdmissionPath::query()->latest('id')->firstOrFail()->slug);
    }

    public function test_admission_path_index_searches_filters_and_paginates(): void
    {
        AdmissionPath::factory()->count(10)->create(['is_published' => true]);
        $target = AdmissionPath::factory()->create([
            'name' => 'Jalur Prestasi Khusus',
            'code' => 'PRESTASI',
            'slug' => 'jalur-prestasi-khusus',
            'is_published' => false,
            'sort_order' => 99,
        ]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index', ['q' => 'PRESTASI']))
            ->assertOk()
            ->assertSee('Jalur Prestasi Khusus')
            ->assertDontSee('Jalur Utama');

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Jalur Prestasi Khusus');

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index', ['status' => 'published']))
            ->assertOk()
            ->assertDontSee('Jalur Prestasi Khusus');

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');

        $this->assertSame($target->id, AdmissionPath::query()->where('code', 'PRESTASI')->firstOrFail()->id);
    }

    public function test_editor_gets_forbidden_and_guest_redirected_on_all_admission_path_routes(): void
    {
        $path = AdmissionPath::factory()->create();
        $editor = User::factory()->editor()->create();

        $requests = [
            ['get', route('admin.admission-paths.index')],
            ['get', route('admin.admission-paths.create')],
            ['post', route('admin.admission-paths.store')],
            ['get', route('admin.admission-paths.show', $path)],
            ['get', route('admin.admission-paths.edit', $path)],
            ['put', route('admin.admission-paths.update', $path)],
            ['delete', route('admin.admission-paths.destroy', $path)],
        ];

        foreach ($requests as [$method, $url]) {
            $this->actingAs($editor)->{$method}($url)->assertForbidden();
            auth()->logout();
            $this->{$method}($url)->assertRedirect(route('login'));
        }

        $this->assertDatabaseHas('admission_paths', ['id' => $path->id]);
    }
}
