<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RolePermissionSeeder::class,
            UnitSeeder::class
        ]);

        $superadmin = User::create([
            'name' => 'Superadmin',
            'username' => 'superadmin',
            'email' => 'superadmin@example.com',
            'password' => bcrypt('Waeng123'),
            'status' => 'Active',
            'type' => 'admin'
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('AdminWaeng123'),
            'status' => 'Active',
            'type' => 'admin'
        ]);

        $umkm = User::create([
            'name' => 'Umkm',
            'username' => 'umkm',
            'email' => 'umkm@example.com',
            'password' => bcrypt('UmkmWaeng123'),
            'status' => 'Active',
            'type' => 'umkm'
        ]);

        $superadmin->assignRole(1);
        $admin->assignRole(2);
        $umkm->assignRole(3);
    }
}
