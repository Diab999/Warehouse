<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\User;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::first();
        
        if ($adminUser) {
            Warehouse::create([
                'name' => 'Main Warehouse',
                'location' => '123 Business Street, Downtown',
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]);

            Warehouse::create([
                'name' => 'Secondary Warehouse',
                'location' => '456 Industrial Avenue, North District',
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]);

            Warehouse::create([
                'name' => 'Storage Facility',
                'location' => '789 Warehouse Road, East Side',
                'status' => 'inactive',
                'created_by' => $adminUser->id,
            ]);
        }
    }
}
