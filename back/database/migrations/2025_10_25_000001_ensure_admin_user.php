<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $email = env('ADMIN_EMAIL') ?? config('app.bootstrap_admin_email');
        $password = env('ADMIN_PASSWORD') ?? config('app.bootstrap_admin_password');
        $name = env('ADMIN_NAME') ?? config('app.bootstrap_admin_name', 'Administrador');
        $role = env('ADMIN_ROLE') ?? config('app.bootstrap_admin_role', 'admin');

        if (! $email || ! $password) {
            // Sin credenciales configuradas no se crea usuario.
            return;
        }

        DB::table('users')->updateOrInsert(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $email = env('ADMIN_EMAIL') ?? config('app.bootstrap_admin_email');

        if (! $email) {
            return;
        }

        DB::table('users')
            ->where('email', $email)
            ->delete();
    }
};
