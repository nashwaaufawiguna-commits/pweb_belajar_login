<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permission untuk Dashboard ──
        Permission::create(['name' => 'view-dashboard', 'guard_name' => 'web']);

        // ── Permission untuk User Management ──
        Permission::create(['name' => 'view-users', 'guard_name' => 'web']);
        Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        Permission::create(['name' => 'delete-users', 'guard_name' => 'web']);

        // ── Permission BARU untuk Role Management ──
        Permission::create(['name' => 'view-roles', 'guard_name' => 'web']);
        Permission::create(['name' => 'create-roles', 'guard_name' => 'web']);
        Permission::create(['name' => 'edit-roles', 'guard_name' => 'web']);
        Permission::create(['name' => 'delete-roles', 'guard_name' => 'web']);

        // Buat role Admin dan beri SEMUA permission
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo([
            'view-dashboard',
            'view-users',
            'edit-users',
            'delete-users',
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',
        ]);

        // Buat role Manager, hanya boleh akses dashboard
        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo(['view-dashboard']);

        // Buat user Admin
        $adminUser = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $adminUser->assignRole('admin');

        // Buat user Manager
        $managerUser = User::create([
            'name'     => 'Manager User',
            'email'    => 'manager@example.com',
            'password' => Hash::make('password'),
        ]);
        $managerUser->assignRole('manager');
    }
}
