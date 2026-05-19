<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            'users',
            'units',
            'product-categories',
            'umkms',
            'tickets',
            'ticket-sales',
            'water-usage-prices',
            'water-usages',
            'umkms',
            'umkm-products',
            'umkm-users',
            'umkm-product-sales',
            'role-permissions',
            'blogs'
        ];

        $actions = [
            'view',
            'create',
            'update',
            'delete'
        ];

        foreach ($features as $feature) {
            foreach ($actions as $action) {
                $permissionName = $action . '_' . $feature;
                if (!Permission::where('name', $permissionName)->exists()) {
                    Permission::create(['name' => $permissionName]);
                }
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Superadmin']);
        $superAdmin->syncPermissions(Permission::pluck('name'));

        $ticketingStaff = Role::firstOrCreate(['name' => 'Admin']);
        $ticketingStaff->syncPermissions(Permission::where('name', 'like', '%ticket%')->orWhere('name', 'like', '%water%')->pluck('name'));

        $umkm = Role::firstOrCreate(['name' => 'Pengusaha UMKM']);
        $umkm->syncPermissions(Permission::where('name', 'like', "%umkm-%")->orWhere('name', 'like', '%water-usages%')->pluck('name'));
    }
}
