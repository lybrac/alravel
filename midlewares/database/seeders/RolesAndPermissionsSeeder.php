<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Membuat permissions
        Permission::create(['name' => 'view reports']);
        Permission::create(['name' => 'manage products']);

        // Membuat roles
        $adminRole = Role::create(['name' => 'super-admin']);
        $managerRole = Role::create(['name' => 'admin']);

        // Assign permissions ke role
        $adminRole->givePermissionTo(['view reports', 'manage products']);
        $managerRole->givePermissionTo('view reports');
    }
}