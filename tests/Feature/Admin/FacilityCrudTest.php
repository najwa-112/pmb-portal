<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeImageUpload;
use Tests\TestCase;

class FacilityCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_editor_can_open_facility_pages(): void
    {
        foreach ([User::factory()->admin()->create(), User::factory()->editor()->create()] as $user) {
            $this->actingAs($user)
                ->get(route('admin.facilities.index'))
                ->assertOk()
                ->assertSee('Fasilitas');

            $this->actingAs($user)
                ->get(route('admin.facilities.create'))
                ->assertOk()
                ->assertSee('Tambah Fasilitas');
        }
    }

    public function test_editor_can_create_update_and_delete_facility(): void
    {
        config(['pmb.upload_disk' => 'public']);
        Storage::fake('public');
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Terpadu',
            'category' => 'Fasilitas Utama',
            'description' => 'Ruang praktikum terpadu.',
            'sort_order' => 1,
            'is_published' => '1',
            'is_featured' => '1',
            'image' => FakeImageUpload::make('lab.jpg'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->firstOrFail();
        $this->assertSame('laboratorium-terpadu', $facility->slug);
        $this->assertTrue($facility->is_published);
        $this->assertTrue($facility->is_featured);
        $this->assertNotNull($facility->image_path);

        $this->actingAs($editor)
            ->get(route('admin.facilities.show', $facility))
            ->assertOk()
            ->assertSee('Laboratorium Terpadu');

        $this->actingAs($editor)
            ->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('Edit Fasilitas');

        $this->actingAs($editor)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Laboratorium Terpadu Vokasi',
                'slug' => $facility->slug,
                'description' => 'Deskripsi baru.',
                'is_published' => '1',
                'is_featured' => '0',
            ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('Laboratorium Terpadu Vokasi', $facility->name);
        $this->assertTrue($facility->is_published);
        $this->assertFalse($facility->is_featured);

        $this->actingAs($editor)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_facility_validates_required_name_and_unique_slug(): void
    {
        $admin = User::factory()->admin()->create();

        Facility::factory()->create(['slug' => 'perpustakaan']);

        $this->actingAs($admin)->post(route('admin.facilities.store'), [])
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Perpustakaan Pusat',
            'slug' => 'perpustakaan',
        ])->assertSessionHasErrors('slug');
    }

    public function test_facility_index_filters_status_and_paginates(): void
    {
        Facility::factory()->count(11)->create(['is_published' => true]);

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.facilities.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Belum ada fasilitas');

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.facilities.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');
    }
}
