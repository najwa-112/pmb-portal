<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed akun Admin dan Editor dari konfigurasi environment.
     */
    public function run(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_EDITOR] as $role) {
            $config = config("pmb.seed.{$role}");
            $email = $config['email'] ?? null;
            $password = $config['password'] ?? null;

            if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
                throw new RuntimeException(
                    'Kredensial seeder untuk '.$role.' belum diatur. Isi PMB_'
                    .strtoupper($role).'_EMAIL dan PMB_'.strtoupper($role).'_PASSWORD pada environment.'
                );
            }

            Validator::make(
                ['email' => $email, 'password' => $password],
                [
                    'email' => ['required', 'email'],
                    'password' => ['required', 'string', 'min:8'],
                ]
            )->validate();

            // Password di-hash otomatis melalui cast 'hashed' pada model User.
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $config['name'],
                    'role' => $role,
                    'password' => $password,
                ]
            );
        }
    }
}
