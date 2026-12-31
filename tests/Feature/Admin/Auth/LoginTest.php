<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('shows login page to guest', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('Admin Panel');
});

it('logs in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('secret123'),
        'status' => 'active',
    ]);

    $this->post('/admin/login', [
        'email' => 'test@example.com',
        'password' => 'secret123',
    ])->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials', function () {
    User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('secret123'),
        'status' => 'active',
    ]);

    $this->post('/admin/login', [
        'email' => 'test@example.com',
        'password' => 'wrongpass',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rejects inactive user', function () {
    User::factory()->create([
        'email' => 'inactive@example.com',
        'password' => bcrypt('secret123'),
        'status' => 'inactive',
    ]);

    $this->post('/admin/login', [
        'email' => 'inactive@example.com',
        'password' => 'secret123',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rate limits after 5 failed attempts', function () {
    User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('secret123'),
        'status' => 'active',
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/admin/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpass',
        ]);
    }

    $this->post('/admin/login', [
        'email' => 'test@example.com',
        'password' => 'secret123',
    ])->assertSessionHasErrors('email');
});