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
        $this->call([
            RoleSeeder::class,
            BranchSeeder::class,
            ProductCategorySeeder::class,
            SampleDataSeeder::class,
        ]);

        // Create default users
        $customerRole = \App\Models\Role::where('name', 'customer')->first();
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        $superAdminRole = \App\Models\Role::where('name', 'superadmin')->first();
        $storeEmployeeRole = \App\Models\Role::where('name', 'store_employee')->first();

        // Create Super Admin
        \App\Models\User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@ecommerce.com',
            'role_id' => $superAdminRole->id,
            'phone' => '081234567890',
            'status' => 'active',
        ]);

        // Create Admin
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@ecommerce.com',
            'role_id' => $adminRole->id,
            'phone' => '081234567891',
            'status' => 'active',
        ]);

        // Create Store Employee
        \App\Models\User::factory()->create([
            'name' => 'Store Employee',
            'email' => 'employee@ecommerce.com',
            'role_id' => $storeEmployeeRole->id,
            'phone' => '081234567892',
            'status' => 'active',
        ]);

        // Create Test Customer
        \App\Models\User::factory()->create([
            'name' => 'Customer User',
            'email' => 'customer@ecommerce.com',
            'role_id' => $customerRole->id,
            'phone' => '081234567893',
            'status' => 'active',
        ]);

        // Create additional sample customers
        \App\Models\User::factory(5)->create([
            'role_id' => $customerRole->id,
            'status' => 'active',
        ]);
    }
}
