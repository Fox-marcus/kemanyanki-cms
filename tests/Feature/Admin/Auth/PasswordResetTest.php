<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    Notification::fake();
});

it('shows forgot password page', function () {
    $this->get('/admin/forgot-password')
        ->assertOk()
        ->assertSee('Forgot Password');
});

it('sends reset link for existing active user', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'status' => 'active',
    ]);

    $this->post('/admin/forgot-password', ['email' => 'test@example.com'])
        ->assertSessionHas('status');

    Notification::assertSentTo($user, \App\Notifications\AdminResetPasswordNotification::class);
});

it('returns same message for unknown email (anti-enumeration)', function () {
    $this->post('/admin/forgot-password', ['email' => 'unknown@example.com'])
        ->assertSessionHas('status');
});