<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleData(): void
    {
        News::factory()->count(2)->create();
        Announcement::factory()->count(3)->create();
        StudyProgram::factory()->count(4)->create();
        Facility::factory()->count(5)->create();
        AdmissionPath::factory()->count(6)->create();
        Inquiry::factory()->count(7)->create();
    }

    public function test_admin_sees_all_six_summary_cards_with_correct_counts(): void
    {
        $this->seedSampleData();
        $admin = User::factory()->admin()->create(['name' => 'Admin Poliban']);

        $response = $this->actingAs($admin)->get(route('admin.access'));

        $response->assertOk()
            ->assertSee('Dashboard', false)
            ->assertSee('Selamat datang, Admin Poliban')
            ->assertSeeInOrder([
                'Berita', '2',
                'Pengumuman', '3',
                'Program Studi', '4',
                'Fasilitas', '5',
                'Jalur Seleksi', '6',
                'Data Minat Calon Mahasiswa', '7',
            ]);

        $this->assertCount(6, $response->viewData('cards'));
    }

    public function test_editor_only_sees_four_allowed_summary_cards(): void
    {
        $this->seedSampleData();
        $editor = User::factory()->editor()->create(['name' => 'Editor Poliban']);

        $response = $this->actingAs($editor)->get(route('admin.access'));

        $response->assertOk()
            ->assertSee('Selamat datang, Editor Poliban')
            ->assertSeeInOrder([
                'Berita', '2',
                'Pengumuman', '3',
                'Program Studi', '4',
                'Fasilitas', '5',
            ]);

        $this->assertSame(
            ['Berita', 'Pengumuman', 'Program Studi', 'Fasilitas'],
            array_column($response->viewData('cards'), 'label')
        );
    }

    public function test_editor_does_not_see_admin_only_cards_or_labels(): void
    {
        $this->seedSampleData();
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.access'))
            ->assertOk()
            ->assertDontSee('Jalur Seleksi')
            ->assertDontSee('Data Minat Calon Mahasiswa')
            ->assertDontSee('Manajemen Pengguna');
    }

    public function test_admin_navigation_menu_shows_administration_links(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.access'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee(route('admin.users.index'), false)
            ->assertSee(route('admin.admission-paths.index'), false)
            ->assertSee(route('admin.inquiries.index'), false);
    }

    public function test_editor_navigation_menu_hides_administration_links(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.access'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.admission-paths.index'), false)
            ->assertDontSee(route('admin.inquiries.index'), false);
    }

    public function test_guest_accessing_dashboard_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_dashboard_uses_responsive_grid_and_stitch_design_tokens(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.access'))
            ->assertOk()
            ->assertSeeHtml('grid-cols-1 sm:grid-cols-2 lg:grid-cols-3')
            ->assertSeeHtml('bg-navy')
            ->assertSeeHtml('text-offwhite')
            ->assertSeeHtml('bg-beige')
            ->assertSeeHtml('bg-terracotta-tint')
            ->assertSeeHtml('font-display');
    }
}
