@extends('layouts.app')

@section('title', 'Edit Produk: ' . $product->name . ' - Alyora Boutique')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb / Back button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Produk
        </a>
        <span class="text-xs text-slate-400">Route: PUT /products/{{ $product->id }}</span>
    </div>

    <!-- Card Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
        <div class="border-b border-slate-100 pb-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="text-xs font-mono font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700">SKU: {{ $product->sku }}</span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 mt-1 font-serif">
                    Edit Data Produk
                </h1>
            </div>
            <div class="text-sm">
                <span class="text-slate-500">Stok Saat Ini:</span>
                <span class="font-bold text-slate-800 ml-1">{{ $product->stock }} unit</span>
            </div>
        </div>

        <!-- Form Edit Produk (Slide 12, 18, 25) -->
        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Baris 1: SKU & Nama Produk -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="sku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode SKU <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="sku"
                           id="sku"
                           value="{{ old('sku', $product->sku) }}"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('sku') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all font-mono"
                           required>
                    @error('sku')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Busana / Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $product->name) }}"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('name') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all"
                           required>
                    @error('name')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: Kategori & Harga -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kategori Butik <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id"
                            id="category_id"
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('category_id') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white"
                            required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Harga Jual (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-semibold text-slate-400 pointer-events-none">Rp</span>
                        <input type="number"
                               name="price"
                               id="price"
                               value="{{ old('price', (int)$product->price) }}"
                               min="0"
                               step="1000"
                               class="w-full pl-10 pr-3.5 py-2.5 text-sm rounded-xl border @error('price') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all"
                               required>
                    </div>
                    @error('price')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- Baris 3: Batas Minimum Stok -->
            <div class="p-4 rounded-xl bg-slate-50/75 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex-1">
                    <label for="minimum_stock" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Batas Minimum Stok (Peringatan) <span class="text-rose-500">*</span>
                    </label>
                    <span class="text-xs text-slate-400">Peringatan otomatis aktif saat persediaan &le; batas minimum ini.</span>
                </div>
                <div class="w-full sm:w-48">
                    <input type="number"
                           name="minimum_stock"
                           id="minimum_stock"
                           value="{{ old('minimum_stock', $product->minimum_stock) }}"
                           min="0"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('minimum_stock') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white"
                           required>
                    @error('minimum_stock')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- Baris 4: Deskripsi Produk -->
            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi / Catatan Produk
                </label>
                <textarea name="description"
                          id="description"
                          rows="4"
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('description') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                @enderror
            </div>

            <!-- Baris 5: Pilihan Supplier Rekanan (Many-to-Many) -->
            @if(isset($suppliers) && $suppliers->isNotEmpty())
            @php
                $assignedSupplierIds = old('supplier_ids', $product->suppliers->pluck('id')->toArray());
            @endphp
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    Supplier Rekanan (Many-to-Many)
                </label>
                <p class="text-xs text-slate-400">Pilih pemasok yang menyediakan busana ini untuk mempermudah pemesanan dan pencatatan riwayat stok.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                    @foreach($suppliers as $supplier)
                        <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200/80 bg-white hover:border-rose-300 cursor-pointer transition-colors text-xs">
                            <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}"
                                   {{ in_array($supplier->id, $assignedSupplierIds) ? 'checked' : '' }}
                                   class="rounded text-rose-600 focus:ring-rose-500">
                            <div>
                                <span class="font-semibold text-slate-800">{{ $supplier->name }}</span>
                                <span class="text-slate-400 block text-[10px]">{{ $supplier->contact_person ? 'Kontak: ' . $supplier->contact_person : 'Pemasok butik' }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Tombol Aksi Form -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Ubah Jumlah Stok via Mutasi &rarr;
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white font-semibold text-sm shadow-sm hover:shadow transition-all duration-200">
                        Perbarui Produk
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
