<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('logs out authenticated user', function () {
    $user = User::factory()->create(['status' => 'active']);
    $this->actingAs($user);

    $this->post('/admin/logout')->assertRedirect('/admin/login');
    $this->assertGuest();
});

it('requires authentication for dashboard', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});