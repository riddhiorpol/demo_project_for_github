<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'vendor.create',
            'vendor.view',
            'vendor.edit',
            'vendor.delete',

            'product.create',
            'product.view',
            'product.edit',
            'product.delete',
        ];

        foreach($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }
        
        $admin = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        $vendor = Role::firstOrCreate([
            'name' => 'Vendor',
            'guard_name' => 'web'
        ]);

        $customer = Role::firstOrCreate([
            'name' => 'Customer',
            'guard_name' => 'web'
        ]);

        $vendor->syncPermissions([
            'product.view',
            'product.create',
            'product.edit',
            'product.delete',
        ]);

        $admin->syncPermissions($permissions);
    }
}
