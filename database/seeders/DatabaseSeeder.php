<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tab;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

         $tabs = [
            ['name' => 'Dashboard',       'slug' => 'dashboard',       'route' => 'dashboard',   'order' => 1],
            ['name' => 'Reports',         'slug' => 'reports',         'route' => 'reports',     'order' => 2],
            ['name' => 'Users',           'slug' => 'users',           'route' => 'users',       'order' => 3],
            ['name' => 'Settings',        'slug' => 'settings',        'route' => 'settings',    'order' => 4],
            ['name' => 'Role Management', 'slug' => 'role-management', 'route' => 'roles.index', 'order' => 5],
            ['name' => 'Documents',       'slug' => 'documents',       'route' => 'documents', 'order' => 6],
            ['name' => 'Pipeline',      'slug' => 'pipeline',      'route' => 'pipeline',  'order' => 7],
            ['name' => 'Candidates',      'slug' => 'candidates',      'route' => 'candidate.index',  'order' => 8],
            ['name' => 'Ai Insights',      'slug' => 'ai-insights',      'route' => 'ai-insights.index',  'order' => 9],
            ['name' => 'Upload Resume',   'slug' => 'upload-resume',   'route' => 'upload-resume.index', 'order' => 10],
        ];

        foreach ($tabs as $tab) {
            Tab::updateOrCreate(['slug' => $tab['slug']], $tab);
        }

        // Roles
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Full access']
        );

        $staffRole = Role::updateOrCreate(
            ['slug' => 'staff'],
            ['name' => 'Staff', 'description' => 'Attendance and dashboard only']
        );

        // Assign tabs
        $adminRole->tabs()->sync(Tab::all()->pluck('id'));
        $staffRole->tabs()->sync(
            Tab::whereIn('slug', ['dashboard', 'attendance'])->pluck('id')
        );

        // Users
        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'gender'   => 'male',
                'password' => bcrypt('password'),
                'active'   => true,
                'role_id'  => $adminRole->id,
            ]
        );

        User::updateOrCreate(
            ['name' => 'jane'],
            [
                'gender'   => 'female',
                'password' => bcrypt('password'),
                'active'   => true,
                'role_id'  => $staffRole->id,
            ]
        );

        User::updateOrCreate(
            ['name' => 'john'],
            [
                'gender'   => 'male',
                'password' => bcrypt('password'),
                'active'   => false,
                'role_id'  => $staffRole->id,
            ]
        );
    }
}
