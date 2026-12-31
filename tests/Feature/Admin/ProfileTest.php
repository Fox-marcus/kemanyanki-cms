<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('shows profile page for authenticated user', function () {
    $user = User::factory()->create(['status' => 'active']);
    $this->actingAs($user);

    $this->get('/admin/profile')
        ->assertOk()
        ->assertSee($user->email);
});

it('updates profile information', function () {
    $user = User::factory()->create(['status' => 'active']);
    $this->actingAs($user);

    $this->put('/admin/profile', [
        'name' => 'Updated Name',
        'email' => $user->email,
        'phone' => '+255700000000',
        'department' => 'IT',
        'position' => 'Developer',
        'bio' => 'Test bio',
    ])->assertRedirect('/admin/profile');

    $user->refresh();
    expect($user->name)->toBe('Updated Name');
    expect($user->phone)->toBe('+255700000000');
});

it('changes password with valid current password', function () {
    $user = User::factory()->create([
        'status' => 'active',
        'password' => bcrypt('OldPass!2026'),
    ]);
    $this->actingAs($user);

    $this->put('/admin/profile/password', [
        'current_password' => 'OldPass!2026',
        'password' => 'NewPass!2026',
        'password_confirmation' => 'NewPass!2026',
    ])->assertRedirect('/admin/profile');

    $user->refresh();
    expect(Hash::check('NewPass!2026', $user->password))->toBeTrue();
});

it('rejects wrong current password', function () {
    $user = User::factory()->create([
        'status' => 'active',
        'password' => bcrypt('OldPass!2026'),
    ]);
    $this->actingAs($user);

    $this->put('/admin/profile/password', [
        'current_password' => 'WrongPass',
        'password' => 'NewPass!2026',
        'password_confirmation' => 'NewPass!2026',
    ])->assertSessionHasErrors('current_password');
});