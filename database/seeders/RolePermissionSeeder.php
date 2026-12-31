<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Pages
            'pages.view', 'pages.create', 'pages.edit', 'pages.delete', 'pages.publish', 'pages.approve',
            // Services
            'services.view', 'services.create', 'services.edit', 'services.delete', 'services.publish', 'services.approve',
            // Projects
            'projects.view', 'projects.create', 'projects.edit', 'projects.delete', 'projects.publish', 'projects.approve',
            // News
            'news.view', 'news.create', 'news.edit', 'news.delete', 'news.publish', 'news.approve',
            // Industries
            'industries.view', 'industries.create', 'industries.edit', 'industries.delete', 'industries.publish',
            // Careers
            'careers.view', 'careers.create', 'careers.edit', 'careers.delete', 'careers.publish',
            // Job applications
            'applications.view', 'applications.review', 'applications.status', 'applications.export',
            // Media
            'media.view', 'media.upload', 'media.edit', 'media.delete',
            // Clients/Partners
            'clients.view', 'clients.create', 'clients.edit', 'clients.delete', 'clients.publish',
            // Team
            'team.view', 'team.create', 'team.edit', 'team.delete', 'team.publish',
            // Certifications
            'certifications.view', 'certifications.create', 'certifications.edit', 'certifications.delete', 'certifications.publish',
            // Testimonials
            'testimonials.view', 'testimonials.create', 'testimonials.edit', 'testimonials.delete', 'testimonials.publish',
            // HSE / Quality
            'hse.manage', 'quality.manage',
            // Documents
            'documents.view', 'documents.create', 'documents.edit', 'documents.delete', 'documents.publish',
            // Inquiries
            'inquiries.view', 'inquiries.assign', 'inquiries.status', 'inquiries.notes', 'inquiries.export',
            // Menus
            'menus.manage',
            // Settings
            'settings.view', 'settings.manage',
            // SEO
            'seo.manage',
            // Users / Roles
            'users.view', 'users.create', 'users.edit', 'users.delete', 'users.assign-roles',
            'roles.view', 'roles.manage',
            // Audit
            'audit.view',
            // Workflow
            'workflow.review', 'workflow.approve', 'workflow.publish',
            // Languages
            'languages.manage',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // Roles
        $superAdmin      = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $managingDirector = Role::firstOrCreate(['name' => 'managing_director', 'guard_name' => 'web']);
        $websiteManager  = Role::firstOrCreate(['name' => 'website_manager', 'guard_name' => 'web']);
        $contentEditor   = Role::firstOrCreate(['name' => 'content_editor', 'guard_name' => 'web']);
        $projectManager  = Role::firstOrCreate(['name' => 'project_manager', 'guard_name' => 'web']);
        $hrOfficer       = Role::firstOrCreate(['name' => 'hr_officer', 'guard_name' => 'web']);
        $marketingOfficer = Role::firstOrCreate(['name' => 'marketing_officer', 'guard_name' => 'web']);
        $hseOfficer      = Role::firstOrCreate(['name' => 'hse_officer', 'guard_name' => 'web']);
        $viewer          = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);

        // Super Admin: all
        $superAdmin->givePermissionTo(Permission::all());

        // Managing Director: everything except user/role/settings management
        $mdPerms = Permission::whereNotIn('name', [
            'users.delete', 'roles.manage', 'settings.manage', 'languages.manage',
        ])->get();
        $managingDirector->givePermissionTo($mdPerms);

        // Website Manager: content + settings view + menus + media
        $websiteManager->givePermissionTo([
            'pages.view','pages.create','pages.edit','pages.delete','pages.publish','pages.approve',
            'services.view','services.create','services.edit','services.delete','services.publish','services.approve',
            'projects.view','projects.create','projects.edit','projects.delete','projects.publish','projects.approve',
            'news.view','news.create','news.edit','news.delete','news.publish','news.approve',
            'industries.view','industries.create','industries.edit','industries.delete','industries.publish',
            'team.view','team.create','team.edit','team.delete','team.publish',
            'testimonials.view','testimonials.create','testimonials.edit','testimonials.delete','testimonials.publish',
            'media.view','media.upload','media.edit','media.delete',
            'menus.manage','seo.manage','settings.view',
            'hse.manage','quality.manage',
            'documents.view','documents.create','documents.edit','documents.delete','documents.publish',
            'workflow.review','workflow.approve','workflow.publish',
        ]);

        // Content Editor: create/edit, no publish/delete
        $contentEditor->givePermissionTo([
            'pages.view','pages.create','pages.edit',
            'services.view','services.create','services.edit',
            'projects.view','projects.create','projects.edit',
            'news.view','news.create','news.edit',
            'industries.view','industries.create','industries.edit',
            'team.view','team.create','team.edit',
            'media.view','media.upload',
            'hse.manage','quality.manage',
            'documents.view','documents.create','documents.edit',
        ]);

        // Project Manager: projects + related
        $projectManager->givePermissionTo([
            'projects.view','projects.create','projects.edit','projects.delete',
            'projects.publish','projects.approve',
            'services.view','industries.view','clients.view','clients.create','clients.edit',
            'media.view','media.upload',
            'pages.view',
        ]);

        // HR Officer: careers + applications
        $hrOfficer->givePermissionTo([
            'careers.view','careers.create','careers.edit','careers.delete','careers.publish',
            'applications.view','applications.review','applications.status','applications.export',
            'media.view','media.upload',
            'pages.view',
        ]);

        // Marketing Officer: news, testimonials, SEO, clients
        $marketingOfficer->givePermissionTo([
            'news.view','news.create','news.edit','news.delete','news.publish',
            'testimonials.view','testimonials.create','testimonials.edit','testimonials.delete','testimonials.publish',
            'clients.view','clients.create','clients.edit','clients.delete','clients.publish',
            'media.view','media.upload','media.edit','media.delete',
            'seo.manage','menus.manage','pages.view','pages.create','pages.edit',
            'workflow.review','workflow.approve','workflow.publish',
        ]);

        // HSE Officer: HSE + quality + documents
        $hseOfficer->givePermissionTo([
            'hse.manage','quality.manage',
            'documents.view','documents.create','documents.edit','documents.delete','documents.publish',
            'media.view','media.upload',
            'pages.view',
        ]);

        // Viewer: read-only
        $viewer->givePermissionTo([
            'pages.view','services.view','projects.view','news.view','industries.view',
            'careers.view','applications.view','media.view','clients.view','team.view',
            'certifications.view','testimonials.view','documents.view','inquiries.view',
            'audit.view',
        ]);

        $this->command->info('✓ Roles: 9');
        $this->command->info('✓ Permissions: ' . Permission::count());
    }
}