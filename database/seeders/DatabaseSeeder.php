<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@inventory.test'],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => 'Admin123!',
            ]
        );

        User::firstOrCreate(
            ['email' => 'gudang@inventory.test'],
            [
                'name' => 'Petugas Gudang',
                'role' => 'staff',
                'password' => 'Gudang123!',
            ]
        );
        
        DB::table('products')->insert([
            [
                'sku' => 'BRG-001',
                'name' => 'Laptop ASUS Vivobook 14',
                'category' => 'Elektronik',
                'stock' => 20,
                'minimum_stock' => 15,
                'selling_price' => 7200000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-002',
                'name' => 'Mouse Wireless Logitech M220',
                'category' => 'Aksesoris',
                'stock' => 80,
                'minimum_stock' => 40,
                'selling_price' => 195000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-003',
                'name' => 'Keyboard Mechanical Keychron K2',
                'category' => 'Aksesoris',
                'stock' => 100,
                'minimum_stock' => 20,
                'selling_price' => 1100000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-004',
                'name' => 'Monitor LG 24 Inch IPS',
                'category' => 'Elektronik',
                'stock' => 20,
                'minimum_stock' => 10,
                'selling_price' => 1850000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-005',
                'name' => 'Printer Canon PIXMA G3010',
                'category' => 'Elektronik',
                'stock' => 20,
                'minimum_stock' => 10,
                'selling_price' => 1850000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-006',
                'name' => 'Hard Disk External Seagate 1TB',
                'category' => 'Aksesoris',
                'stock' => 80,
                'minimum_stock' => 25,
                'selling_price' => 950000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [   
                'sku' => 'BRG-007',
                'name' => 'Router WiFi TP-Link Archer C6',
                'category' => 'Elektronik',
                'stock' => 20,
                'minimum_stock' => 12,
                'selling_price' => 550000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-008',
                'name' => 'Headset Gaming Razer Kraken X',
                'category' => 'Aksesoris',
                'stock' => 20,
                'minimum_stock' => 18,
                'selling_price' => 850000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-009',
                'name' => 'Smartphone Samsung Galaxy A52',
                'category' => 'Elektronik',
                'stock' => 20,
                'minimum_stock' => 30,
                'selling_price' => 4200000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-010',
                'name' => 'Tablet Apple iPad (9th Gen)',
                'category' => 'Elektronik',
                'stock' => 20,
                'minimum_stock' => 5,
                'selling_price' => 5200000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-011',
                'name' => 'Kabel HDMI 2.0 1.5m',
                'category' => 'Aksesoris',
                'stock' => 200,
                'minimum_stock' => 50,
                'selling_price' => 75000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-012',
                'name' => 'Power Bank Anker 10000mAh',
                'category' => 'Aksesoris',
                'stock' => 20,
                'minimum_stock' => 22,
                'selling_price' => 450000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-013',
                'name' => 'Speaker Bluetooth JBL Flip 5',
                'category' => 'Aksesoris',
                'stock' => 20,
                'minimum_stock' => 15,
                'selling_price' => 1000000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'sku' => 'BRG-014',
                'name' => 'Webcam Logitech C920 HD',
                'category' => 'Aksesoris',
                'stock' => 12,
                'minimum_stock' => 10,
                'selling_price' => 1200000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
