@extends('layouts.app')

@section('title', 'Daftar Produk Inventaris - Alyora Boutique')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Katalog Butik</span>
                <span class="text-xs text-slate-400">&bull; Total: {{ $products->total() }} Produk</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 mt-1 font-serif">
                Daftar Produk
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Kelola data pakaian butik, harga eceran, kategori, serta kontrol persediaan stok barang.
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white font-medium text-sm shadow-sm hover:shadow transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Produk Baru
                </a>
            @else
                <a href="{{ route('stock-movements.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-medium text-sm shadow-sm hover:shadow transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Catat Mutasi Stok
                </a>
            @endif
        </div>
    </div>

    <!-- Filter, Search, and Sort Bar (Slide 32, 38, 41) -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
            <!-- Search Input -->
            <div class="lg:col-span-2">
                <label for="search" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Pencarian</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text"
                           name="search"
                           id="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama busana atau kode SKU..."
                           class="w-full pl-10 pr-4 py-2 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all">
                </div>
            </div>

            <!-- Filter Category -->
            <div>
                <label for="category_id" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Kategori</label>
                <select name="category_id" id="category_id" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Stock Status -->
            <div>
                <label for="stock_status" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Status Stok</label>
                <select name="stock_status" id="stock_status" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('stock_status') === 'available' ? 'selected' : '' }}>Stok Aman (&gt; Min)</option>
                    <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>⚠️ Stok Kritis (&le; Min)</option>
                    <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>❌ Habis (0)</option>
                </select>
            </div>

            <!-- Sort By -->
            <div>
                <label for="sort_by" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Urutan</label>
                <div class="flex gap-1.5">
                    <select name="sort_by" id="sort_by" class="w-full py-2 px-2.5 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white">
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Terbaru</option>
                        <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="price" {{ request('sort_by') === 'price' ? 'selected' : '' }}>Harga</option>
                        <option value="stock" {{ request('sort_by') === 'stock' ? 'selected' : '' }}>Jumlah Stok</option>
                    </select>
                    <select name="sort_direction" class="w-20 py-2 px-2 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all bg-white">
                        <option value="desc" {{ request('sort_direction') === 'desc' ? 'selected' : '' }}>Desc</option>
                        <option value="asc" {{ request('sort_direction') === 'asc' ? 'selected' : '' }}>Asc</option>
                    </select>
                </div>
            </div>

            <!-- Form Action Buttons -->
            <div class="sm:col-span-2 lg:col-span-5 flex items-center justify-end gap-2 pt-1 border-t border-slate-100">
                @if(request()->hasAny(['search', 'category_id', 'stock_status', 'sort_by']))
                    <a href="{{ route('products.index') }}" class="px-3.5 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors">
                        Reset Filter
                    </a>
                @endif
                <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-xl transition-all shadow-sm">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Product Listing Table (Slide 24, 39) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th scope="col" class="px-6 py-4">SKU / Kode</th>
                        <th scope="col" class="px-6 py-4">Nama Produk</th>
                        <th scope="col" class="px-6 py-4">Kategori</th>
                        <th scope="col" class="px-6 py-4 text-right">Harga Satuan</th>
                        <th scope="col" class="px-6 py-4 text-center">Status Stok</th>
                        <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- SKU -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $product->sku }}
                                </span>
                            </td>

                            <!-- Product Name & Description Preview -->
                            <td class="px-6 py-4">
                                <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-900 hover:text-rose-600 transition-colors block">
                                    {{ $product->name }}
                                </a>
                                @if($product->description)
                                    <span class="text-xs text-slate-400 line-clamp-1 mt-0.5">
                                        {{ Str::limit($product->description, 60) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Category (Slide 33 & 34 Relationship) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($product->category)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/60">
                                        {{ $product->category->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tanpa Kategori</span>
                                @endif
                            </td>

                            <!-- Price -->
                            <td class="px-6 py-4 whitespace-nowrap text-right font-medium text-slate-900">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <!-- Stock & Business Rule Alert (Slide 28, 41) -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($product->stock <= 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span>
                                        Habis (0)
                                    </span>
                                @elseif($product->isLowStock())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800" title="Stok berada di bawah atau sama dengan batas minimum: {{ $product->minimum_stock }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-ping"></span>
                                        Kritis ({{ $product->stock }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        {{ $product->stock }} unit
                                    </span>
                                @endif
                                <span class="block text-[10px] text-slate-400 mt-0.5">Min: {{ $product->minimum_stock }}</span>
                            </td>

                            <!-- Actions (Resource Controller CRUD) -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Detail -->
                                    <a href="{{ route('products.show', $product) }}"
                                       class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors"
                                       title="Lihat Detail & Riwayat Stok">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    <!-- Edit (Khusus Admin) -->
                                    @if(Auth::check() && Auth::user()->isAdmin())
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="p-1.5 rounded-lg text-amber-600 hover:text-amber-800 hover:bg-amber-50 transition-colors"
                                           title="Edit Data Produk (Admin)">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Delete Form (Khusus Admin) -->
                                        <form action="{{ route('products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}? Tindakan ini tidak dapat dibatalkan.');"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors"
                                                    title="Hapus Produk (Admin)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                <p class="text-base font-medium text-slate-600">Tidak ada produk yang cocok dengan pencarian.</p>
                                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci atau atur ulang filter pencarian.</p>
                                <a href="{{ route('products.index') }}" class="inline-block mt-3 text-xs font-semibold text-rose-600 hover:text-rose-800">
                                    &larr; Tampilkan Semua Produk
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar (Slide 24, 38, 41) -->
        @if($products->hasPages())
            <div class="px-6 py-4 bg-slate-50/75 border-t border-slate-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
