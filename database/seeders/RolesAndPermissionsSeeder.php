<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Customer Management
            'view customers',
            'create customers', 
            'edit customers',
            'delete customers',
            
            // Vehicle Management
            'view vehicles',
            'create vehicles',
            'edit vehicles', 
            'delete vehicles',
            
            // Inventory Management
            'view inventory',
            'create products',
            'edit products',
            'delete products',
            'manage suppliers',
            'create purchase orders',
            'receive stock',
            'adjust stock',
            
            // Operations Management
            'view job cards',
            'create job cards',
            'edit job cards',
            'approve job cards',
            'complete job cards',
            'generate invoices',
            
            // Employee Management
            'view employees',
            'create employees',
            'edit employees', 
            'delete employees',
            'manage attendance',
            'generate payroll',
            
            // Reports
            'view reports',
            'generate reports',
            'export reports',
            
            // SMS & Notifications
            'send sms',
            'view sms logs',
            
            // System Administration
            'manage users',
            'manage roles',
            'system settings',
            'backup data',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $managerRole = Role::create(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'view customers', 'create customers', 'edit customers',
            'view vehicles', 'create vehicles', 'edit vehicles',
            'view inventory', 'create products', 'edit products', 'manage suppliers', 'create purchase orders', 'receive stock',
            'view job cards', 'create job cards', 'edit job cards', 'approve job cards', 'complete job cards', 'generate invoices',
            'view employees', 'manage attendance', 'generate payroll',
            'view reports', 'generate reports', 'export reports',
            'send sms', 'view sms logs',
        ]);

        $supervisorRole = Role::create(['name' => 'supervisor']);
        $supervisorRole->givePermissionTo([
            'view customers', 'create customers', 'edit customers',
            'view vehicles', 'create vehicles', 'edit vehicles',
            'view inventory', 'receive stock',
            'view job cards', 'create job cards', 'edit job cards', 'approve job cards', 'complete job cards',
            'view employees', 'manage attendance',
            'view reports',
            'send sms',
        ]);

        $cashierRole = Role::create(['name' => 'cashier']);
        $cashierRole->givePermissionTo([
            'view customers', 'create customers', 'edit customers',
            'view vehicles', 'create vehicles', 'edit vehicles',
            'view inventory',
            'view job cards', 'create job cards', 'edit job cards',
            'view reports',
        ]);
    }
}
