<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Jalankan: php artisan db:seed --class=SupplierSeeder
     */
    public function run(): void
    {
        $suppliers = [
            ['name' => 'PT Surya Elektronik Sentosa', 'supplier_type' => 'Distributor Utama', 'phone' => '091238784765', 'email' => 'sales@suryaelektronik.test', 'address' => 'Jl. Industri Raya No. 4, Semarang'],
            ['name' => 'PT Sumber Rezeki', 'supplier_type' => 'Distributor Utama', 'phone' => '08123456789', 'email' => 'info@sumberrezeki.test', 'address' => 'Jl. Industri Raya, Semarang'],
            ['name' => 'CV Aksesoris Jaya', 'supplier_type' => 'Grosir', 'phone' => '081355501122', 'email' => 'order@aksesorisjaya.test', 'address' => 'Jl. Pemuda No. 21, Semarang'],
            ['name' => 'Toko Gadget Mandiri', 'supplier_type' => 'Agen', 'phone' => '081277788899', 'email' => null, 'address' => 'Jl. Pandanaran No. 8, Semarang'],
        ];

        foreach ($suppliers as $data) {
            Supplier::firstOrCreate(['name' => $data['name']], $data + ['is_active' => true]);
        }

        // Hubungkan produk yang belum punya supplier secara bergantian.
        $ids = Supplier::orderBy('id')->pluck('id')->all();

        if ($ids === []) {
            return;
        }

        Product::query()->whereNull('supplier_id')->orderBy('id')->get()
            ->each(function (Product $product, int $index) use ($ids) {
                $product->update(['supplier_id' => $ids[$index % count($ids)]]);
            });
    }
}
