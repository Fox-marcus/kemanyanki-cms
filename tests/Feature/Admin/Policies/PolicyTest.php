<?php

use App\Models\Page;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('super_admin can do everything', function () {
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole('super_admin');

    expect($admin->can('pages.create'))->toBeTrue();
    expect($admin->can('users.delete'))->toBeTrue();
    expect($admin->can('settings.manage'))->toBeTrue();
});

it('viewer can only view', function () {
    $viewer = User::factory()->create(['status' => 'active']);
    $viewer->assignRole('viewer');

    expect($viewer->can('pages.view'))->toBeTrue();
    expect($viewer->can('pages.create'))->toBeFalse();
    expect($viewer->can('pages.delete'))->toBeFalse();
});

it('content_editor can create but not publish', function () {
    $editor = User::factory()->create(['status' => 'active']);
    $editor->assignRole('content_editor');

    expect($editor->can('pages.create'))->toBeTrue();
    expect($editor->can('pages.edit'))->toBeTrue();
    expect($editor->can('pages.publish'))->toBeFalse();
    expect($editor->can('pages.delete'))->toBeFalse();
});

it('hr_officer can manage careers and applications', function () {
    $hr = User::factory()->create(['status' => 'active']);
    $hr->assignRole('hr_officer');

    expect($hr->can('careers.create'))->toBeTrue();
    expect($hr->can('applications.view'))->toBeTrue();
    expect($hr->can('applications.review'))->toBeTrue();
    expect($hr->can('pages.create'))->toBeFalse();
});

it('unauthorized user cannot access dashboard', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});