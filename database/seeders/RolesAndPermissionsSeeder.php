<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';

        $permissions = [
            'subscription_requests.manage',
            'deposits.approve',
            'settlements.approve',
            'disputes.manage',
            'refunds.process',
            'customers.manage',
            'stations.manage',
            'plans.manage',
            'audit.view',
            'reports.view',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, $guard);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => $guard]);
        $admin->givePermissionTo(Permission::all());

        Role::firstOrCreate(['name' => 'customer_admin', 'guard_name' => $guard]);
        Role::firstOrCreate(['name' => 'customer_user', 'guard_name' => $guard]);
        Role::firstOrCreate(['name' => 'station_manager', 'guard_name' => $guard]);
        Role::firstOrCreate(['name' => 'attendant', 'guard_name' => $guard]);
    }
}
