<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Warehouse;

class UserWarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::first();
        $warehouses = Warehouse::all();
        
        if ($adminUser && $warehouses->count() > 0) {
            // Assign admin user to all warehouses
            $adminUser->warehouses()->attach($warehouses->pluck('id'));
            
            // Create a test user and assign to first warehouse only
            $testUser = User::create([
                'name' => 'Test User',
                'email' => 'test@warehouse.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
            
            $testUser->warehouses()->attach($warehouses->first()->id);
            
            // Create another test user and assign to multiple warehouses
            $multiUser = User::create([
                'name' => 'Multi Warehouse User',
                'email' => 'multi@warehouse.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
            
            $multiUser->warehouses()->attach($warehouses->take(2)->pluck('id'));
        }
    }
}
