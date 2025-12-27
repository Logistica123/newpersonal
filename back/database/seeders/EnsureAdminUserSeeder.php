<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EnsureAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('app.bootstrap_admin_email') ?? env('ADMIN_EMAIL');
        $password = config('app.bootstrap_admin_password') ?? env('ADMIN_PASSWORD');
        $name = config('app.bootstrap_admin_name') ?? env('ADMIN_NAME', 'Administrador');
        $role = config('app.bootstrap_admin_role') ?? env('ADMIN_ROLE', 'admin');

        if (! $email || ! $password) {
            // Sin credenciales configuradas no se crea usuario.
            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
            ]
        );
    }
}
