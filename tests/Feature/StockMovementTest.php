<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test business rules pergerakan stok:
     * 1. Stok Masuk menambah total stok produk
     * 2. Stok Keluar mengurangi stok produk
     * 3. Stok Keluar melebihi sisa stok ditolak (mencegah stok negatif)
     */
    public function test_stock_movement_business_rules(): void
    {
        $staff = User::create([
            'name' => 'Staff Toko',
            'username' => 'staff_stock',
            'email' => 'staff_stock@alyora.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);
        $this->actingAs($staff);

        $category = Category::create([
            'name' => 'Dress Pesta',
            'slug' => 'dress-pesta',
        ]);

        $supplier = Supplier::create([
            'name' => 'Supplier Kain Jaya',
            'email' => 'supplier@kainjaya.com',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'ALY-TEST-STOCK',
            'name' => 'Dress Kaftan Satin',
            'price' => 300000,
            'stock' => 10,
            'minimum_stock' => 5,
        ]);

        // 1. Stok Masuk (+15) -> Total stok menjadi 25
        $inResponse = $this->post(route('stock-movements.store'), [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'type' => 'in',
            'quantity' => 15,
            'reference_number' => 'PO-001',
            'notes' => 'Pemasukan restock tambahan',
        ]);
        $inResponse->assertRedirect(route('stock-movements.index'));
        $this->assertEquals(25, $product->fresh()->stock);

        // 2. Stok Keluar (-8) -> Total stok menjadi 17
        $outResponse = $this->post(route('stock-movements.store'), [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 8,
            'reference_number' => 'SO-001',
            'notes' => 'Penjualan butik',
        ]);
        $outResponse->assertRedirect(route('stock-movements.index'));
        $this->assertEquals(17, $product->fresh()->stock);

        // 3. Business Rule P4: Stok Keluar melebihi ketersediaan (mencoba mengeluarkan 30 padahal stok hanya 17)
        // Harus ditolak dengan validasi error dan stok tidak boleh berubah
        $invalidOutResponse = $this->post(route('stock-movements.store'), [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 30,
            'notes' => 'Mencoba pengeluaran melebihi stok',
        ]);
        $invalidOutResponse->assertSessionHasErrors('quantity');
        $this->assertEquals(17, $product->fresh()->stock); // Stok tetap aman 17
    }
}
