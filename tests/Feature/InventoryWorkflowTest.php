<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'secret',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->post(route('products.store'), [
            'sku' => 'BRG-001',
            'name' => 'Kertas A4',
            'category' => 'Alat tulis',
            'unit' => 'rim',
            'minimum_stock' => 3,
            'selling_price' => 55000,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'BRG-001',
            'name' => 'Kertas A4',
            'stock' => 0,
        ]);
    }

    public function test_staff_can_record_stock_in_and_out(): void
    {
        $staff = User::create([
            'name' => 'Petugas',
            'email' => 'staff@example.test',
            'password' => 'secret',
            'role' => 'staff',
        ]);
        $product = Product::create([
            'sku' => 'BRG-002',
            'name' => 'Pulpen',
            'category' => 'Alat tulis',
            'unit' => 'pcs',
            'stock' => 5,
            'minimum_stock' => 1,
            'selling_price' => 3000,
        ]);

        $this->actingAs($staff)->post(route('movements.store', 'masuk'), [
            'product_id' => $product->id,
            'quantity' => 3,
            'notes' => 'Pembelian',
        ])->assertRedirect(route('movements.index'));

        $this->actingAs($staff)->post(route('movements.store', 'keluar'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('movements.index'));

        $this->assertSame(6.0, (float) $product->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => StockMovement::TYPE_OUT,
            'stock_before' => 8,
            'stock_after' => 6,
        ]);
    }

    public function test_staff_cannot_manage_products(): void
    {
        $staff = User::create([
            'name' => 'Petugas',
            'email' => 'staff@example.test',
            'password' => 'secret',
            'role' => 'staff',
        ]);

        $this->actingAs($staff)->get(route('products.index'))->assertForbidden();
    }

    public function test_stock_cannot_be_taken_below_zero(): void
    {
        $staff = User::create([
            'name' => 'Petugas',
            'email' => 'staff@example.test',
            'password' => 'secret',
            'role' => 'staff',
        ]);
        $product = Product::create([
            'sku' => 'BRG-003',
            'name' => 'Map',
            'category' => 'Alat tulis',
            'unit' => 'pcs',
            'stock' => 2,
            'minimum_stock' => 0,
            'selling_price' => 1000,
        ]);

        $this->actingAs($staff)->post(route('movements.store', 'keluar'), [
            'product_id' => $product->id,
            'quantity' => 3,
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(2.0, (float) $product->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }
}
