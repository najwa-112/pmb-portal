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

class NewsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_editor_can_open_news_management_pages(): void
    {
        foreach ([User::factory()->admin()->create(), User::factory()->editor()->create()] as $user) {
            $this->actingAs($user)
                ->get(route('admin.news.index'))
                ->assertOk()
                ->assertSee('Berita');

            $this->actingAs($user)
                ->get(route('admin.news.create'))
                ->assertOk()
                ->assertSee('Tambah Berita');
        }
    }

    public function test_editor_can_create_update_and_delete_news_with_image(): void
    {
        config(['pmb.upload_disk' => 'public']);
        Storage::fake('public');
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Kegiatan Sosialisasi PMB',
            'category' => 'Sosialisasi',
            'excerpt' => 'Ringkasan kegiatan.',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
            'is_published' => '1',
            'image' => FakeImageUpload::make('pertama.jpg'),
        ])->assertRedirect(route('admin.news.index'));

        $news = News::query()->firstOrFail();
        $this->assertSame('kegiatan-sosialisasi-pmb', $news->slug);
        $this->assertSame(['Paragraf pertama.', 'Paragraf kedua.'], $news->body);
        $this->assertTrue($news->is_published);
        $this->assertNotNull($news->published_at);
        $this->assertNotNull($news->image_path);

        $firstImage = str_replace('/storage/', '', $news->image_path);
        Storage::disk('public')->assertExists($firstImage);

        $this->actingAs($editor)
            ->get(route('admin.news.show', $news))
            ->assertOk()
            ->assertSee('Kegiatan Sosialisasi PMB');

        $this->actingAs($editor)
            ->get(route('admin.news.edit', $news))
            ->assertOk()
            ->assertSee('Edit Berita');

        $this->actingAs($editor)
            ->put(route('admin.news.update', $news), [
                'title' => 'Kegiatan Sosialisasi PMB Diperbarui',
                'slug' => $news->slug,
                'body' => 'Isi yang diperbarui.',
                'is_published' => '0',
                'image' => FakeImageUpload::make('kedua.jpg'),
            ])->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame('Kegiatan Sosialisasi PMB Diperbarui', $news->title);
        $this->assertFalse($news->is_published);
        $this->assertNull($news->published_at);
        $this->assertNotSame($firstImage, str_replace('/storage/', '', $news->image_path));
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $news->image_path));

        $currentImage = str_replace('/storage/', '', $news->image_path);
        $this->actingAs($editor)
            ->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($currentImage);
    }

    public function test_news_store_rejects_invalid_input_and_non_image_upload(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.news.store'), [])
            ->assertSessionHasErrors(['title', 'body']);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.news.store'), [
                'title' => 'Berita dengan berkas salah',
                'body' => 'Isi berita.',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');
    }

    public function test_news_slug_is_unique_and_cannot_collide_with_announcements(): void
    {
        $admin = User::factory()->admin()->create();

        News::create([
            'title' => 'Judul Berita',
            'slug' => 'judul-berita',
            'body' => ['Isi.'],
            'is_published' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Judul Berita',
            'slug' => 'judul-berita',
            'body' => ['Isi duplikat.'],
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Judul Berita',
            'slug' => '',
            'body' => ['Isi.'],
        ])->assertRedirect(route('admin.news.index'));

        $this->assertSame('judul-berita-2', News::query()->latest('id')->firstOrFail()->slug);

        Announcement::create([
            'title' => 'Judul Pengumuman',
            'slug' => 'judul-pengumuman',
            'body' => ['Isi.'],
            'is_published' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita Bentrok',
            'slug' => 'judul-pengumuman',
            'body' => ['Isi.'],
        ])->assertSessionHasErrors('slug');
    }

    public function test_news_index_supports_search_status_filter_and_pagination(): void
    {
        News::factory()->count(12)->create(['is_published' => true]);
        News::factory()->create(['title' => 'Berita Khusus', 'slug' => 'berita-khusus', 'is_published' => false]);

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('halaman 1 dari 2');

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.news.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.news.index', ['q' => 'Berita Khusus']))
            ->assertOk()
            ->assertSee('Berita Khusus')
            ->assertDontSee('halaman 2 dari');

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.news.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Berita Khusus');
    }

    public function test_guest_is_redirected_from_news_management(): void
    {
        $this->get(route('admin.news.index'))->assertRedirect(route('login'));
        $this->get(route('admin.news.create'))->assertRedirect(route('login'));
    }
}
