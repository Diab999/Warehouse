<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',
            
            // Product Management
            'view products',
            'create products',
            'edit products',
            'delete products',
            
            // Supplier Management
            'view suppliers',
            'create suppliers',
            'edit suppliers',
            'delete suppliers',
            
            // Inventory Management
            'view inventory',
            'update inventory',
            'manage stock levels',
            
            // Purchase Orders
            'view purchase orders',
            'create purchase orders',
            'edit purchase orders',
            'approve purchase orders',
            'delete purchase orders',
            
            // Reports
            'view reports',
            'export reports',
            
            // System Settings
            'manage system settings',
            'view audit logs',
            
            // Warehouse Management
            'view warehouses',
            'create warehouses',
            'edit warehouses',
            'delete warehouses',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        // Assign all permissions to Super Admin
        $superAdminRole->givePermissionTo(Permission::all());

        // Assign limited permissions to Admin
        $adminPermissions = [
            'view products', 'create products', 'edit products', 'delete products',
            'view suppliers', 'create suppliers', 'edit suppliers', 'delete suppliers',
            'view inventory', 'update inventory', 'manage stock levels',
            'view purchase orders', 'create purchase orders', 'edit purchase orders', 'approve purchase orders',
            'view reports', 'export reports',
            'view warehouses', 'create warehouses', 'edit warehouses', 'delete warehouses',
        ];
        $adminRole->givePermissionTo($adminPermissions);

        // Assign basic permissions to User (for frontend API access)
        $userPermissions = [
            'view products',
            'view suppliers',
            'view purchase orders',
        ];
        $userRole->givePermissionTo($userPermissions);
    }
}
