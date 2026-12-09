<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    protected const MODULES = [
        'pages' => ['view', 'create', 'edit', 'delete'],
        'programs' => ['view', 'create', 'edit', 'delete'],
        'events' => ['view', 'create', 'edit', 'delete'],
        'blog' => ['view', 'create', 'edit', 'delete'],
        'blog-categories' => ['view', 'create', 'edit', 'delete'],
        'blog-tags' => ['view', 'create', 'edit', 'delete'],
        'pen' => ['view', 'create', 'edit', 'delete'],
        'pen-categories' => ['view', 'create', 'edit', 'delete'],
        'books' => ['view', 'create', 'edit', 'delete'],
        'book-categories' => ['view', 'create', 'edit', 'delete'],
        'resources' => ['view', 'create', 'edit', 'delete'],
        'resource-categories' => ['view', 'create', 'edit', 'delete'],
        'gallery' => ['view', 'create', 'edit', 'delete'],
        'news' => ['view', 'create', 'edit', 'delete'],
        'video-news' => ['view', 'create', 'edit', 'delete'],
        'sliders' => ['view', 'create', 'edit', 'delete'],
        'featured' => ['view', 'create', 'edit', 'delete'],
        'partners' => ['view', 'create', 'edit', 'delete'],
        'collaborate-partners' => ['view', 'create', 'edit', 'delete'],
        'testimonials' => ['view', 'create', 'edit', 'delete'],
        'faqs' => ['view', 'create', 'edit', 'delete'],
        'pen-feed' => ['view', 'create', 'edit', 'delete'],
        'users' => ['view', 'create', 'edit', 'delete'],
        'admins' => ['view', 'create', 'edit', 'delete'],
        'settings' => ['view', 'update', 'export'],
        'seo' => ['view', 'update'],
        'activity' => ['view', 'export'],
        'contacts' => ['view', 'delete'],
        'newsletter' => ['view', 'export'],
        'roles' => ['view', 'create', 'edit', 'delete'],
        'permissions' => ['view', 'create', 'edit', 'delete'],
    ];

    protected const ROLES = [
        'Super Admin' => [],
        'Administrator' => [
            'pages.*', 'programs.*', 'events.*', 'blog.*',
            'blog-categories.*', 'blog-tags.*',
            'pen.*', 'pen-categories.*',
            'books.*', 'book-categories.*',
            'resources.*', 'resource-categories.*',
            'gallery.*', 'news.*', 'video-news.*',
            'partners.*', 'collaborate-partners.*',
            'testimonials.*', 'faqs.*',
            'pen-feed.*',
            'sliders.*',
            'users.*', 'admins.*',
            'settings.*',
            'seo.*',
            'activity.*',
            'contacts.*',
            'newsletter.*',
            'roles.*',
        ],
        'Editor' => [
            'pages.view', 'pages.create', 'pages.edit',
            'programs.view', 'programs.create', 'programs.edit',
            'events.view', 'events.create', 'events.edit',
            'blog.view', 'blog.create', 'blog.edit',
            'blog-categories.view', 'blog-categories.create', 'blog-categories.edit',
            'blog-tags.view', 'blog-tags.create', 'blog-tags.edit',
            'pen.view', 'pen.create', 'pen.edit',
            'pen-categories.view', 'pen-categories.create', 'pen-categories.edit',
            'pen-feed.view', 'pen-feed.create', 'pen-feed.edit',
            'books.view', 'books.create', 'books.edit',
            'book-categories.view', 'book-categories.create', 'book-categories.edit',
            'resources.view', 'resources.create', 'resources.edit',
            'resource-categories.view', 'resource-categories.create', 'resource-categories.edit',
            'gallery.view', 'gallery.create', 'gallery.edit',
            'news.view', 'news.create', 'news.edit',
            'video-news.view', 'video-news.create', 'video-news.edit',
            'partners.view', 'partners.create', 'partners.edit',
            'collaborate-partners.view', 'collaborate-partners.create', 'collaborate-partners.edit',
            'testimonials.view', 'testimonials.create', 'testimonials.edit',
            'faqs.view', 'faqs.create', 'faqs.edit',
            'sliders.view', 'sliders.create', 'sliders.edit',
            'activity.view',
        ],
        'Content Manager' => [
            'pages.view', 'pages.create', 'pages.edit',
            'programs.view', 'programs.create', 'programs.edit',
            'events.view', 'events.create', 'events.edit',
            'blog.view', 'blog.create', 'blog.edit',
            'blog-categories.view', 'blog-categories.create', 'blog-categories.edit',
            'blog-tags.view', 'blog-tags.create', 'blog-tags.edit',
            'pen.view', 'pen.create', 'pen.edit',
            'pen-categories.view', 'pen-categories.create', 'pen-categories.edit',
            'books.view', 'books.create', 'books.edit',
            'book-categories.view', 'book-categories.create', 'book-categories.edit',
            'resources.view', 'resources.create', 'resources.edit',
            'resource-categories.view', 'resource-categories.create', 'resource-categories.edit',
            'gallery.view', 'gallery.create', 'gallery.edit',
            'news.view', 'news.create', 'news.edit',
            'video-news.view', 'video-news.create', 'video-news.edit',
            'partners.view', 'partners.create', 'partners.edit',
            'collaborate-partners.view', 'collaborate-partners.create', 'collaborate-partners.edit',
            'testimonials.view', 'testimonials.create', 'testimonials.edit',
            'faqs.view', 'faqs.create', 'faqs.edit',
            'sliders.view', 'sliders.create', 'sliders.edit',
            'pen-feed.view', 'pen-feed.create', 'pen-feed.edit',
            'activity.view',
        ],
        'Viewer' => [
            'pages.view',
            'programs.view',
            'events.view',
            'blog.view',
            'blog-categories.view',
            'blog-tags.view',
            'pen.view',
            'pen-categories.view',
            'books.view',
            'book-categories.view',
            'resources.view',
            'resource-categories.view',
            'gallery.view',
            'news.view',
            'video-news.view',
            'partners.view',
            'collaborate-partners.view',
            'testimonials.view',
            'faqs.view',
            'pen-feed.view',
            'sliders.view',
            'activity.view',
        ],
    ];

    public function run(): void
    {
        $this->createPermissions();
        $this->createRoles();
        $this->assignSuperAdminToFirstUser();
    }

    protected function createPermissions(): void
    {
        $count = 0;

        foreach (self::MODULES as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$module}.{$action}";

                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
                $count++;
            }
        }

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->command?->info("Synced {$count} permissions.");
    }

    protected function createRoles(): void
    {
        $permissions = Permission::all()->groupBy(fn ($p) => explode('.', $p->name)[0]);

        foreach (self::ROLES as $roleName => $patterns) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            if ($roleName === 'Super Admin') {
                $role->syncPermissions(Permission::all());

                continue;
            }

            $assigned = collect();

            foreach ($patterns as $pattern) {
                if (str_ends_with($pattern, '.*')) {
                    $module = substr($pattern, 0, -2);
                    $modulePerms = $permissions->get($module, collect());
                    $assigned = $assigned->merge($modulePerms->pluck('name'));
                } else {
                    $assigned->push($pattern);
                }
            }

            $permissionModels = Permission::whereIn('name', $assigned->unique())->get();
            $role->syncPermissions($permissionModels);
        }

        $this->command?->info('Created '.count(self::ROLES).' roles with permissions.');
    }

    protected function assignSuperAdminToFirstUser(): void
    {
        $user = User::first();

        if ($user && $user->role !== 'admin') {
            $user->update(['role' => 'admin']);
            $this->command?->info("Promoted user {$user->email} to admin.");
        }
    }
}
