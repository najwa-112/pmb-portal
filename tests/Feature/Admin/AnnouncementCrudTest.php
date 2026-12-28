<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeImageUpload;
use Tests\TestCase;

class AnnouncementCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_editor_can_open_announcement_management_pages(): void
    {
        foreach ([User::factory()->admin()->create(), User::factory()->editor()->create()] as $user) {
            $this->actingAs($user)
                ->get(route('admin.announcements.index'))
                ->assertOk()
                ->assertSee('Pengumuman');

            $this->actingAs($user)
                ->get(route('admin.announcements.create'))
                ->assertOk()
                ->assertSee('Tambah Pengumuman');
        }
    }

    public function test_editor_can_create_update_and_delete_announcement(): void
    {
        config(['pmb.upload_disk' => 'public']);
        Storage::fake('public');
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Jadwal Seleksi',
            'category' => 'Informasi Seleksi',
            'excerpt' => 'Ringkasan jadwal.',
            'body' => "Paragraf satu.\nParagraf dua.",
            'is_published' => '1',
            'image' => FakeImageUpload::make('pengumuman.jpg'),
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->firstOrFail();
        $this->assertSame('pengumuman-jadwal-seleksi', $announcement->slug);
        $this->assertSame(['Paragraf satu.', 'Paragraf dua.'], $announcement->body);
        $this->assertNotNull($announcement->image_path);

        $this->actingAs($editor)
            ->get(route('admin.announcements.show', $announcement))
            ->assertOk()
            ->assertSee('Pengumuman Jadwal Seleksi');

        $this->actingAs($editor)
            ->get(route('admin.announcements.edit', $announcement))
            ->assertOk()
            ->assertSee('Edit Pengumuman');

        $this->actingAs($editor)
            ->put(route('admin.announcements.update', $announcement), [
                'title' => 'Pengumuman Jadwal Seleksi Revisi',
                'slug' => $announcement->slug,
                'body' => 'Isi revisi.',
                'is_published' => '0',
            ])->assertRedirect(route('admin.announcements.index'));

        $announcement->refresh();
        $this->assertSame('Pengumuman Jadwal Seleksi Revisi', $announcement->title);
        $this->assertFalse($announcement->is_published);
        $this->assertNull($announcement->published_at);

        $this->actingAs($editor)
            ->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_announcement_slug_cannot_collide_with_news(): void
    {
        $admin = User::factory()->admin()->create();

        News::create([
            'title' => 'Judul Berita',
            'slug' => 'judul-berita',
            'body' => ['Isi.'],
            'is_published' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Bentrok',
            'slug' => 'judul-berita',
            'body' => ['Isi.'],
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Judul Berita',
            'slug' => '',
            'body' => ['Isi.'],
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertSame('judul-berita-2', Announcement::query()->latest('id')->firstOrFail()->slug);
    }

    public function test_announcement_store_validates_required_fields(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.announcements.store'), [])
            ->assertSessionHasErrors(['title', 'body']);
    }

    public function test_announcement_index_paginates(): void
    {
        Announcement::factory()->count(11)->create();

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.announcements.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');
    }
}
