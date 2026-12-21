<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    /**
     * Display a listing of stock movements.
     */
    public function index(Request $request): View
    {
        $query = StockMovement::with(['product.category', 'supplier'])->latest();

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($productId = $request->input('product_id')) {
            $query->where('product_id', $productId);
        }

        $movements = $query->paginate(15)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('stock_movements.index', compact('movements', 'products'));
    }

    /**
     * Show form to create new stock transaction (IN / OUT / ADJUSTMENT).
     */
    public function create(Request $request): View
    {
        $products = Product::with('category')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $selectedProductId = $request->input('product_id');

        return view('stock_movements.create', compact('products', 'suppliers', 'selectedProductId'));
    }

    /**
     * Store new stock transaction and apply business rules.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'product_id.required' => 'Pilih produk yang akan diproses.',
            'type.required' => 'Jenis pergerakan stok wajib dipilih.',
            'quantity.required' => 'Jumlah kuantitas wajib diisi.',
            'quantity.min' => 'Jumlah harus minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            if ($validated['type'] === 'in') {
                $product->stock += $validated['quantity'];
            } elseif ($validated['type'] === 'out') {
                // Business rule: Stok tidak boleh bernilai negatif
                if ($product->stock < $validated['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok tidak mencukupi! Stok saat ini untuk '{$product->name}' adalah {$product->stock}, tidak dapat mengeluarkan sejumlah {$validated['quantity']}.",
                    ]);
                }
                $product->stock -= $validated['quantity'];
            } elseif ($validated['type'] === 'adjustment') {
                // Penyesuaian stok opname langsung ke jumlah tertentu
                $product->stock = $validated['quantity'];
            }

            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'reference_number' => $validated['reference_number'] ?: ('MOV-' . strtoupper(uniqid())),
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Transaksi pergerakan stok berhasil dicatat dan stok produk telah diperbarui.');
    }
}
