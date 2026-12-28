<?php

namespace Tests\Feature\Admin;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeImageUpload;
use Tests\TestCase;

class StudyProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_editor_can_open_study_program_pages(): void
    {
        foreach ([User::factory()->admin()->create(), User::factory()->editor()->create()] as $user) {
            $this->actingAs($user)
                ->get(route('admin.study-programs.index'))
                ->assertOk()
                ->assertSee('Program Studi');

            $this->actingAs($user)
                ->get(route('admin.study-programs.create'))
                ->assertOk()
                ->assertSee('Tambah Program Studi');
        }
    }

    public function test_editor_can_create_update_and_delete_study_program(): void
    {
        config(['pmb.upload_disk' => 'public']);
        Storage::fake('public');
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.study-programs.store'), [
            'name' => 'Teknik Informatika',
            'degree' => StudyProgram::DEGREE_D4,
            'field' => 'Rekayasa',
            'department' => 'Jurusan Teknik Elektro',
            'description' => 'Fokus pada rekayasa perangkat lunak.',
            'topics' => "Rekayasa Perangkat Lunak\nSistem Informasi, Jaringan",
            'sort_order' => 3,
            'is_published' => '1',
            'image' => FakeImageUpload::make('prodi.jpg'),
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->firstOrFail();
        $this->assertSame('teknik-informatika', $program->slug);
        $this->assertSame(
            ['Rekayasa Perangkat Lunak', 'Sistem Informasi', 'Jaringan'],
            $program->topics
        );
        $this->assertSame(3, $program->sort_order);
        $this->assertNotNull($program->image_path);

        $this->actingAs($editor)
            ->get(route('admin.study-programs.show', $program))
            ->assertOk()
            ->assertSee('Teknik Informatika');

        $this->actingAs($editor)
            ->get(route('admin.study-programs.edit', $program))
            ->assertOk()
            ->assertSee('Edit Program Studi');

        $this->actingAs($editor)
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Teknik Informatika Terapan',
                'slug' => $program->slug,
                'degree' => StudyProgram::DEGREE_D3,
                'topics' => 'Pemrograman',
                'is_published' => '0',
            ])->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();
        $this->assertSame('Teknik Informatika Terapan', $program->name);
        $this->assertSame(StudyProgram::DEGREE_D3, $program->degree);
        $this->assertSame(['Pemrograman'], $program->topics);
        $this->assertFalse($program->is_published);

        $this->actingAs($editor)
            ->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_study_program_validates_degree_and_unique_slug(): void
    {
        $admin = User::factory()->admin()->create();

        StudyProgram::factory()->create(['slug' => 'teknik-sipil']);

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [])
            ->assertSessionHasErrors(['name', 'degree']);

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Teknik Sipil',
            'slug' => 'teknik-sipil',
            'degree' => 'S2',
        ])->assertSessionHasErrors(['degree', 'slug']);
    }

    public function test_study_program_index_filters_degree_and_paginates(): void
    {
        StudyProgram::factory()->count(10)->d3()->create();
        StudyProgram::factory()->count(2)->d4()->create();

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.study-programs.index', ['degree' => 'D4']))
            ->assertOk()
            ->assertDontSee('halaman 2 dari');

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.study-programs.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');
    }
}
