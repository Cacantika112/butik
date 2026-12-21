@extends('layouts.app')

@section('title', 'Tambah Produk Baru - Alyora Boutique')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb / Back button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Produk
        </a>
        <span class="text-xs text-slate-400">Arsitektur: Form &rarr; Request Validation &rarr; Store &rarr; Redirect</span>
    </div>

    <!-- Card Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
        <div class="border-b border-slate-100 pb-5 mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-serif">
                Tambah Produk Busana Baru
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Lengkapi rincian produk di bawah ini. Pastikan SKU unik dan harga telah sesuai sebelum disimpan.
            </p>
        </div>

        <!-- Form Tambah Produk (Slide 25) -->
        <form method="POST" action="{{ route('products.store') }}" class="space-y-6">
            @csrf

            <!-- Baris 1: SKU & Nama Produk -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="sku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode SKU <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="sku"
                           id="sku"
                           value="{{ old('sku', 'ALY-' . rand(2000, 9999)) }}"
                           placeholder="Contoh: ALY-1055"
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
                           value="{{ old('name') }}"
                           placeholder="Contoh: Abaya Silk Dubai Hitam Elegan"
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
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                               value="{{ old('price') }}"
                               placeholder="Contoh: 350000"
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

            <!-- Baris 3: Stok Awal & Stok Minimum -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 p-4 rounded-xl bg-slate-50/75 border border-slate-100">
                <div>
                    <label for="stock" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Stok Awal Fisik <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           name="stock"
                           id="stock"
                           value="{{ old('stock', 10) }}"
                           min="0"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('stock') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white"
                           required>
                    <span class="text-[11px] text-slate-400 mt-1 block">Akan otomatis dicatat sebagai transaksi stok masuk pertama.</span>
                    @error('stock')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label for="minimum_stock" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Batas Minimum Stok (Peringatan) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           name="minimum_stock"
                           id="minimum_stock"
                           value="{{ old('minimum_stock', 5) }}"
                           min="0"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('minimum_stock') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white"
                           required>
                    <span class="text-[11px] text-slate-400 mt-1 block">Jika stok barang &le; batas ini, sistem akan memicu status kritis.</span>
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
                          placeholder="Jelaskan karakteristik bahan (voal/silk/katun), warna, ukuran, atau instruksi perawatan pakaian..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('description') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all">{{ old('description') }}</textarea>
                @error('description')
                    <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                @enderror
            </div>

            <!-- Baris 5: Pilihan Supplier Rekanan (Many-to-Many) -->
            @if(isset($suppliers) && $suppliers->isNotEmpty())
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    Supplier Rekanan (Opsional)
                </label>
                <p class="text-xs text-slate-400">Pilih pemasok yang menyediakan busana ini untuk mempermudah pemesanan dan pencatatan stok.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                    @foreach($suppliers as $supplier)
                        <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200/80 bg-white hover:border-rose-300 cursor-pointer transition-colors text-xs">
                            <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}"
                                   {{ in_array($supplier->id, old('supplier_ids', [])) ? 'checked' : '' }}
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

            <!-- Tombol Aksi Form (Slide 25) -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white font-semibold text-sm shadow-sm hover:shadow transition-all duration-200">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
