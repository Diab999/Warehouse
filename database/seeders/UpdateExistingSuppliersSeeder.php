<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\User;

class UpdateExistingSuppliersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::first();
        
        if ($adminUser) {
            // Update existing suppliers with new fields
            Supplier::whereNull('status')->update([
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]);
        }
    }
}
