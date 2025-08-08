<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Branch Jakarta Pusat',
                'code' => 'JKT001',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10110',
                'phone' => '021-12345678',
                'email' => 'jakarta.pusat@ecommerce.com',
                'status' => 'open',
                'opening_time' => '08:00:00',
                'closing_time' => '21:00:00',
                'operating_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
            ],
            [
                'name' => 'Branch Surabaya',
                'code' => 'SBY001',
                'address' => 'Jl. Pemuda No. 456, Surabaya, Jawa Timur 60271',
                'phone' => '031-87654321',
                'email' => 'surabaya@ecommerce.com',
                'status' => 'open',
                'opening_time' => '08:30:00',
                'closing_time' => '20:30:00',
                'operating_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Branch Bandung',
                'code' => 'BDG001',
                'address' => 'Jl. Asia Afrika No. 789, Bandung, Jawa Barat 40111',
                'phone' => '022-11223344',
                'email' => 'bandung@ecommerce.com',
                'status' => 'closed',
                'opening_time' => '09:00:00',
                'closing_time' => '20:00:00',
                'operating_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
        ];

        foreach ($branches as $branch) {
            Branch::firstOrCreate(
                ['code' => $branch['code']],
                $branch
            );
        }
    }
}