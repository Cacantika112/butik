@extends('layouts.app')

@section('title', 'Catat Mutasi Stok - Alyora Boutique')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('stock-movements.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Mutasi Stok
        </a>
        <span class="text-xs text-slate-400">Business Rule P4: Pencegahan Stok Negatif & Transaksi Atomik</span>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
        <div class="border-b border-slate-100 pb-5 mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-serif">
                Catat Transaksi Pergerakan Stok
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Gunakan formulir ini untuk mencatat pemasukan dari supplier, penjualan/pengeluaran toko, atau penyesuaian opname stok fisik.
            </p>
        </div>

        <form method="POST" action="{{ route('stock-movements.store') }}" class="space-y-6">
            @csrf

            <!-- Pilihan Produk -->
            <div>
                <label for="product_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Produk Butik <span class="text-rose-500">*</span>
                </label>
                <select name="product_id"
                        id="product_id"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('product_id') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all bg-white"
                        required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                                data-stock="{{ $p->stock }}"
                                {{ (old('product_id', $selectedProductId) == $p->id) ? 'selected' : '' }}>
                            {{ $p->name }} (SKU: {{ $p->sku }}) — Stok Saat Ini: {{ $p->stock }} unit
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                @enderror
            </div>

            <!-- Jenis Transaksi (IN, OUT, ADJUSTMENT) -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Jenis Mutasi <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="relative flex flex-col p-4 rounded-xl border border-slate-200 cursor-pointer hover:border-emerald-400 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="type" value="in" class="text-emerald-600 focus:ring-emerald-500" {{ old('type', 'in') === 'in' ? 'checked' : '' }}>
                            <span class="font-semibold text-slate-800 text-sm">Stok Masuk</span>
                        </div>
                        <span class="text-xs text-slate-500 mt-1 ml-5">Dari supplier / restock persediaan (+).</span>
                    </label>

                    <label class="relative flex flex-col p-4 rounded-xl border border-slate-200 cursor-pointer hover:border-rose-400 focus-within:ring-2 focus-within:ring-rose-500/20 transition-all">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="type" value="out" class="text-rose-600 focus:ring-rose-500" {{ old('type') === 'out' ? 'checked' : '' }}>
                            <span class="font-semibold text-slate-800 text-sm">Stok Keluar</span>
                        </div>
                        <span class="text-xs text-slate-500 mt-1 ml-5">Penjualan / retur / cacat busana (-).</span>
                    </label>

                    <label class="relative flex flex-col p-4 rounded-xl border border-slate-200 cursor-pointer hover:border-blue-400 focus-within:ring-2 focus-within:ring-blue-500/20 transition-all">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="type" value="adjustment" class="text-blue-600 focus:ring-blue-500" {{ old('type') === 'adjustment' ? 'checked' : '' }}>
                            <span class="font-semibold text-slate-800 text-sm">Penyesuaian</span>
                        </div>
                        <span class="text-xs text-slate-500 mt-1 ml-5">Sinkronisasi hasil stok opname fisik.</span>
                    </label>
                </div>
                @error('type')
                    <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                @enderror
            </div>

            <!-- Kuantitas & Supplier -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="quantity" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kuantitas / Jumlah Unit <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           name="quantity"
                           id="quantity"
                           value="{{ old('quantity', 1) }}"
                           min="1"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('quantity') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all"
                           required>
                    @error('quantity')
                        <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label for="supplier_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Supplier / Mitra Pemasok
                    </label>
                    <select name="supplier_id"
                            id="supplier_id"
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all bg-white">
                        <option value="">-- Tidak Ada / Internal --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- No Referensi & Catatan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="reference_number" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Bukti / Surat Jalan
                    </label>
                    <input type="text"
                           name="reference_number"
                           id="reference_number"
                           value="{{ old('reference_number', 'TRX-' . rand(10000, 99999)) }}"
                           placeholder="Contoh: PO-88291 atau SJ-002"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all font-mono">
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Catatan Transaksi
                    </label>
                    <input type="text"
                           name="notes"
                           id="notes"
                           value="{{ old('notes') }}"
                           placeholder="Keterangan transaksi mutasi..."
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('stock-movements.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-semibold text-sm shadow-sm hover:shadow transition-all duration-200">
                    Simpan Transaksi Mutasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
