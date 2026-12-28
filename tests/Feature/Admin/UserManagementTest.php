<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\UserController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_user_list_search_filter_and_paginate(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Aktif']);
        User::factory()->admin()->create(['name' => 'Admin Utama']);
        User::factory()->count(9)->editor()->create();
        User::factory()->editor()->create([
            'name' => 'Editor Khusus',
            'email' => 'editor.khusus@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Admin Utama')
            ->assertSee('Editor Khusus');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'editor.khusus@example.com']))
            ->assertOk()
            ->assertSee('Editor Khusus')
            ->assertDontSee('Admin Utama');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertDontSee('Editor Khusus');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('halaman 2 dari 2');
    }

    public function test_admin_can_create_user_with_hashed_password(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Tambah Pengguna');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@example.com',
            'password' => 'rahasia123',
            'role' => User::ROLE_EDITOR,
        ])->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'editor.baru@example.com')->firstOrFail();
        $this->assertSame('Editor Baru', $created->name);
        $this->assertSame(User::ROLE_EDITOR, $created->role);
        $this->assertNotSame('rahasia123', $created->password);
        $this->assertTrue(Hash::check('rahasia123', $created->password));
    }

    public function test_admin_can_edit_user_and_blank_password_keeps_old_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->editor()->create([
            'name' => 'Editor Lama',
            'password' => 'passwordlama',
        ]);
        $oldHash = $user->password;

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Edit Pengguna')
            ->assertDontSee($oldHash, false);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.diperbarui@example.com',
            'password' => '',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Editor Diperbarui', $user->name);
        $this->assertSame('editor.diperbarui@example.com', $user->email);
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertSame($oldHash, $user->password);
        $this->assertTrue(Hash::check('passwordlama', $user->password));

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.diperbarui@example.com',
            'password' => 'passwordbaru',
            'role' => User::ROLE_EDITOR,
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame(User::ROLE_EDITOR, $user->role);
        $this->assertNotSame($oldHash, $user->password);
        $this->assertTrue(Hash::check('passwordbaru', $user->password));
    }

    public function test_user_validation_rejects_missing_password_duplicate_email_and_invalid_role(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@example.com']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Tanpa Password',
                'email' => 'baru@example.com',
                'role' => User::ROLE_EDITOR,
            ])->assertSessionHasErrors('password');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Email Duplikat',
                'email' => 'admin@example.com',
                'password' => 'rahasia123',
                'role' => User::ROLE_EDITOR,
            ])->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Peran Salah',
                'email' => 'salah@example.com',
                'password' => 'rahasia123',
                'role' => 'superadmin',
            ])->assertSessionHasErrors('role');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'superadmin',
            ])->assertSessionHasErrors('role');
    }

    public function test_admin_cannot_delete_own_account_and_last_admin_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $secondAdmin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $secondAdmin))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $secondAdmin->id]);
        $this->assertSame(1, User::query()->where('role', User::ROLE_ADMIN)->count());

        // Hanya tersisa satu Admin aktif; akun tersebut tidak boleh dihapus.
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();

        $this->assertSame(1, User::query()->where('role', User::ROLE_ADMIN)->count());
    }

    public function test_last_active_admin_guard_blocks_delete_from_distinct_requester(): void
    {
        $lastAdmin = User::factory()->admin()->create();

        $request = Request::create(route('admin.users.destroy', $lastAdmin), 'DELETE');
        $requester = new User([
            'name' => 'Admin Permintaan',
            'email' => 'permintaan@example.com',
            'role' => User::ROLE_ADMIN,
        ]);
        $request->setUserResolver(fn () => $requester);

        try {
            (new UserController)->destroy($request, $lastAdmin);
            $this->fail('Penghapusan Admin terakhir seharusnya ditolak.');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
            $this->assertStringContainsString('Admin terakhir', $exception->getMessage());
        }

        $this->assertDatabaseHas('users', ['id' => $lastAdmin->id]);
    }

    public function test_password_and_hash_are_never_displayed(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'adminrahasia']);
        $editor = User::factory()->editor()->create(['password' => 'editorrahasia']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee($admin->password, false)
            ->assertDontSee($editor->password, false)
            ->assertDontSee('adminrahasia')
            ->assertDontSee('editorrahasia')
            ->assertSee(route('admin.users.destroy', $editor), false)
            ->assertDontSee('<x-admin.delete-form', false);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $editor))
            ->assertOk()
            ->assertDontSee($editor->password, false)
            ->assertDontSee('editorrahasia');
    }

    public function test_editor_gets_forbidden_and_guest_redirected_on_all_user_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $requests = [
            ['get', route('admin.users.index')],
            ['get', route('admin.users.create')],
            ['post', route('admin.users.store')],
            ['get', route('admin.users.edit', $admin)],
            ['put', route('admin.users.update', $admin)],
            ['delete', route('admin.users.destroy', $admin)],
        ];

        foreach ($requests as [$method, $url]) {
            $this->actingAs($editor)->{$method}($url)->assertForbidden();
            auth()->logout();
            $this->{$method}($url)->assertRedirect(route('login'));
        }

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
