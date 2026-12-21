<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test alur lengkap Pertemuan 5:
     * Buka form -> Validasi -> Simpan -> Redirect -> Tampilkan data
     */
    public function test_complete_product_crud_and_validation_flow(): void
    {
        // 0. Akun Admin
        $admin = User::create([
            'name' => 'Admin Alyora',
            'username' => 'admin_tester',
            'email' => 'admin_test@alyora.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $this->actingAs($admin);

        // 1. Kategori & Supplier dummy
        $category = Category::firstOrCreate(
            ['slug' => 'test-hijab'],
            ['name' => 'Test Hijab', 'description' => 'Kategori testing']
        );

        $supplier = Supplier::firstOrCreate(
            ['name' => 'Supplier Kain Silk Test'],
            ['contact_person' => 'Bpk. Ahmad', 'email' => 'ahmad@silktest.com']
        );

        // 2. Membuka form tambah produk (GET /products/create)
        $formResponse = $this->get(route('products.create'));
        $formResponse->assertStatus(200);
        $formResponse->assertSee('Tambah Produk Busana Baru');

        // 3. Validasi: Kirim form kosong untuk memicu validasi error
        $invalidResponse = $this->post(route('products.store'), []);
        $invalidResponse->assertSessionHasErrors(['sku', 'name', 'category_id', 'price', 'stock', 'minimum_stock']);

        // 4. Simpan: Kirim data yang valid
        $testSku = 'TEST-' . rand(1000, 9999);
        $validData = [
            'sku' => $testSku,
            'name' => 'Pashmina Silk Exclusive Test',
            'category_id' => $category->id,
            'price' => 125000,
            'stock' => 20,
            'minimum_stock' => 5,
            'description' => 'Deskripsi busana testing alur P5.',
            'supplier_ids' => [$supplier->id],
        ];

        // 5. Simpan -> Redirect ke products.index
        $storeResponse = $this->post(route('products.store'), $validData);
        $storeResponse->assertRedirect(route('products.index'));
        $storeResponse->assertSessionHas('success');

        // 6. Verifikasi data tersimpan di database
        $this->assertDatabaseHas('products', [
            'sku' => $testSku,
            'name' => 'Pashmina Silk Exclusive Test',
            'stock' => 20,
        ]);

        // 7. Tampilkan data di listing (GET /products?search=...)
        $listResponse = $this->get(route('products.index', ['search' => $testSku]));
        $listResponse->assertStatus(200);
        $listResponse->assertSee($testSku);
        $listResponse->assertSee('Pashmina Silk Exclusive Test');

        // 8. Tampilkan data detail (GET /products/{product})
        $createdProduct = Product::where('sku', $testSku)->firstOrFail();
        $this->assertTrue($createdProduct->suppliers->contains($supplier));
        $showResponse = $this->get(route('products.show', $createdProduct));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($testSku);
        $showResponse->assertSee('Supplier Kain Silk Test');

        // 9. Update produk (PUT /products/{product})
        $updateResponse = $this->put(route('products.update', $createdProduct), [
            'sku' => $testSku,
            'name' => 'Pashmina Silk Exclusive Test Updated',
            'category_id' => $category->id,
            'price' => 135000,
            'minimum_stock' => 8,
            'description' => 'Deskripsi update.',
        ]);
        $updateResponse->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'sku' => $testSku,
            'name' => 'Pashmina Silk Exclusive Test Updated',
            'price' => 135000,
        ]);

        // 10. Hapus produk (DELETE /products/{product})
        $deleteResponse = $this->delete(route('products.destroy', $createdProduct));
        $deleteResponse->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', [
            'sku' => $testSku,
        ]);
    }
}
