<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'customer',
                'display_name' => 'Customer',
                'description' => 'Regular customers who can browse and purchase products',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Administrators who can manage products, categories, and users',
            ],
            [
                'name' => 'superadmin',
                'display_name' => 'Super Admin',
                'description' => 'Super administrators with full system access',
            ],
            [
                'name' => 'store_employee',
                'display_name' => 'Store Employee',
                'description' => 'Store employees who can handle order picking and customer service',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}