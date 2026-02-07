<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::create([
            'name' => 'John Smith',
            'email' => 'john@techsupply.com',
            'phone' => '+1-555-0123',
            'address' => '123 Tech Street, Silicon Valley, CA 94000',
            'company_name' => 'Tech Supply Co.',
            'notes' => 'Primary supplier for electronic components. Reliable delivery.',
        ]);

        Supplier::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah@officeplus.com',
            'phone' => '+1-555-0456',
            'address' => '456 Office Avenue, Business District, NY 10001',
            'company_name' => 'Office Plus Solutions',
            'notes' => 'Office supplies and equipment. Bulk discounts available.',
        ]);

        Supplier::create([
            'name' => 'Mike Chen',
            'email' => 'mike@industrial.com',
            'phone' => '+1-555-0789',
            'address' => '789 Industrial Blvd, Manufacturing Zone, TX 75001',
            'company_name' => 'Industrial Equipment Ltd.',
            'notes' => 'Heavy machinery and industrial tools. 24/7 support.',
        ]);

        Supplier::create([
            'name' => 'Lisa Rodriguez',
            'email' => 'lisa@logistics.com',
            'phone' => '+1-555-0321',
            'address' => '321 Logistics Way, Distribution Center, FL 33101',
            'company_name' => 'Fast Logistics Inc.',
            'notes' => 'Transportation and logistics services. Same-day delivery available.',
        ]);
    }
}
