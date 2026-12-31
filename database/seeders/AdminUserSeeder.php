<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@kemanyanki.local');
        $password = env('ADMIN_PASSWORD', 'ChangeMe!2026');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Administrator',
                'password' => $password,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        if (!$user->hasRole('super_admin')) {
            $user->assignRole('super_admin');
        }

        $this->command->info("✓ Admin user: {$email} (role: super_admin)");
        if ($email === 'admin@kemanyanki.local') {
            $this->command->warn('⚠  Set ADMIN_EMAIL and ADMIN_PASSWORD in .env BEFORE production!');
        }
    }
}