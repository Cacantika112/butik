<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Pengguna (Admin & Staff) - Identik dengan Web P4
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Alyora',
                'email' => 'admin@alyoraboutique.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            [
                'name' => 'Staff Toko Alyora',
                'email' => 'staff@alyoraboutique.com',
                'password' => bcrypt('password'),
                'role' => 'staff',
            ]
        );

        // 2. Kategori Butik
        $categoriesData = [
            ['name' => 'Gamis & Abaya', 'slug' => 'gamis-abaya', 'description' => 'Busana muslimah syar\'i model gamis dan abaya modern.'],
            ['name' => 'Tunik & Blouse', 'slug' => 'tunik-blouse', 'description' => 'Atasan tunik elegan dan blouse kekinian untuk aktivitas harian dan formal.'],
            ['name' => 'Hijab & Pashmina', 'slug' => 'hijab-pashmina', 'description' => 'Jilbab segi empat voal premium, pashmina silk, dan instan hijab.'],
            ['name' => 'Outerwear & Cardigan', 'slug' => 'outerwear-cardigan', 'description' => 'Koleksi blazer, cardigan rajut halus, dan cape eksklusif.'],
            ['name' => 'Rok & Celana Kulot', 'slug' => 'rok-celana-kulot', 'description' => 'Bawahan rok plisket dan celana kulot bahan linen / katun premium.'],
            ['name' => 'Aksesoris & Bros', 'slug' => 'aksesoris-bros', 'description' => 'Bros kristal, pin hijab, dan belt aksesoris pemanis busana.'],
        ];

        $categories = collect();
        foreach ($categoriesData as $data) {
            $categories->push(Category::updateOrCreate(['slug' => $data['slug']], $data));
        }

        // 3. Supplier
        $suppliersData = [
            ['name' => 'PT Silk Raya Tekstil', 'contact_person' => 'Ibu Ratna', 'email' => 'ratna@silkraya.co.id', 'phone' => '081234567890', 'address' => 'Jl. Moh. Toha No. 45, Bandung'],
            ['name' => 'CV Hijab Indah Sukses', 'contact_person' => 'Bpk. Hendra', 'email' => 'hendra@hijabindah.com', 'phone' => '082198765432', 'address' => 'Kawasan Tekstil Cigondewah, Bandung'],
            ['name' => 'Gamis Harmoni Konveksi', 'contact_person' => 'Ibu Siti Khadijah', 'email' => 'siti@gamisharmoni.com', 'phone' => '081377889900', 'address' => 'Jl. Pekalongan Raya No. 12, Pekalongan'],
            ['name' => 'Boutique Apparel Supply', 'contact_person' => 'Bpk. Rizal', 'email' => 'rizal@boutiquesupply.id', 'phone' => '085611223344', 'address' => 'Tanah Abang Blok A Lt. 3, Jakarta Pusat'],
        ];

        $suppliers = collect();
        foreach ($suppliersData as $sData) {
            $suppliers->push(Supplier::updateOrCreate(['name' => $sData['name']], $sData));
        }

        // 4. Products (Minimal 50 produk untuk memenuhi kriteria Slide 30)
        $boutiqueProducts = [
            ['name' => 'Abaya Silk Dubai Hitam', 'price' => 450000, 'stock' => 15, 'min' => 5, 'cat' => 'gamis-abaya'],
            ['name' => 'Gamis Floral Crinkle Lavender', 'price' => 285000, 'stock' => 8, 'min' => 5, 'cat' => 'gamis-abaya'],
            ['name' => 'Abaya Linen French Khimar', 'price' => 520000, 'stock' => 4, 'min' => 5, 'cat' => 'gamis-abaya'],
            ['name' => 'Gamis Brokat Pesta Emerald', 'price' => 650000, 'stock' => 3, 'min' => 5, 'cat' => 'gamis-abaya'],
            ['name' => 'Tunik Katun Toyobo Sage', 'price' => 195000, 'stock' => 22, 'min' => 8, 'cat' => 'tunik-blouse'],
            ['name' => 'Blouse Ruffle Chiffon White', 'price' => 175000, 'stock' => 12, 'min' => 6, 'cat' => 'tunik-blouse'],
            ['name' => 'Tunik Asimetris Motif Pastel', 'price' => 210000, 'stock' => 2, 'min' => 5, 'cat' => 'tunik-blouse'],
            ['name' => 'Pashmina Silk Crinkle Nude', 'price' => 85000, 'stock' => 45, 'min' => 10, 'cat' => 'hijab-pashmina'],
            ['name' => 'Segiempat Voal Ultrafine Mocca', 'price' => 95000, 'stock' => 30, 'min' => 10, 'cat' => 'hijab-pashmina'],
            ['name' => 'Pashmina Inner 2in1 Jersey Black', 'price' => 75000, 'stock' => 5, 'min' => 10, 'cat' => 'hijab-pashmina'],
            ['name' => 'Cardigan Rajut Premium Oat', 'price' => 225000, 'stock' => 14, 'min' => 5, 'cat' => 'outerwear-cardigan'],
            ['name' => 'Blazer Semi Formal Khaki', 'price' => 340000, 'stock' => 9, 'min' => 5, 'cat' => 'outerwear-cardigan'],
            ['name' => 'Rok Plisket Premium Taupe', 'price' => 165000, 'stock' => 18, 'min' => 6, 'cat' => 'rok-celana-kulot'],
            ['name' => 'Kulot Linen Highwaist Olive', 'price' => 185000, 'stock' => 16, 'min' => 6, 'cat' => 'rok-celana-kulot'],
            ['name' => 'Bros Kristal Mutiara Gold', 'price' => 55000, 'stock' => 35, 'min' => 10, 'cat' => 'aksesoris-bros'],
        ];

        $skuIndex = 1001;
        foreach ($boutiqueProducts as $p) {
            $cat = $categories->firstWhere('slug', $p['cat']) ?? $categories->first();
            $product = Product::updateOrCreate(
                ['sku' => 'ALY-' . $skuIndex++],
                [
                    'category_id' => $cat->id,
                    'name' => $p['name'],
                    'description' => 'Produk koleksi istimewa ' . $p['name'] . ' bahan berkualitas premium khas Alyora Boutique.',
                    'price' => $p['price'],
                    'stock' => $p['stock'],
                    'minimum_stock' => $p['min'],
                ]
            );

            // Initial stock movement
            $primarySupplier = $suppliers->random();
            StockMovement::create([
                'product_id' => $product->id,
                'supplier_id' => $primarySupplier->id,
                'type' => 'in',
                'quantity' => $product->stock,
                'reference_number' => 'PO-' . rand(10000, 99999),
                'notes' => 'Stok awal persediaan butik',
            ]);

            // Hubungkan relasi Many-to-Many ke Supplier dengan harga grosir modal
            $product->suppliers()->syncWithoutDetaching([
                $primarySupplier->id => [
                    'supplier_price' => round($product->price * 0.65, -3),
                ]
            ]);
        }

        // Generate remaining products to reach 50+ as in slide 30: Product::factory(50)->create()
        $remaining = 50 - count($boutiqueProducts);
        for ($i = 0; $i < $remaining; $i++) {
            $sku = 'ALY-' . $skuIndex++;
            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $categories->random()->id,
                    'name' => 'Alyora ' . fake()->randomElement(['Elegance', 'Signature', 'Glamour', 'Modest', 'Classic', 'Royal']) . ' ' . fake()->word(),
                    'description' => fake()->sentence(10),
                    'price' => fake()->numberBetween(65, 550) * 1000,
                    'stock' => fake()->numberBetween(0, 50),
                    'minimum_stock' => fake()->numberBetween(5, 10),
                ]
            );

            $randomSupplier = $suppliers->random();
            if ($product->stock > 0 && $product->stockMovements()->count() === 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'supplier_id' => $randomSupplier->id,
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'reference_number' => 'PO-' . rand(10000, 99999),
                    'notes' => 'Pemasukan stok batch #' . rand(1, 10),
                ]);
            }

            $product->suppliers()->syncWithoutDetaching([
                $randomSupplier->id => [
                    'supplier_price' => round($product->price * 0.65, -3),
                ]
            ]);
        }
    }
}
