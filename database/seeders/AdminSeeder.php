<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder {
    public function run() {
        Admin::create([
            'username' => 'admin',
            'password_hash' => Hash::make('Admin@2026!'),
            'email' => 'admin@kemanyanki.co.tz',
            'full_name' => 'Administrator',
            'role' => 'admin',
        ]);
    }
}