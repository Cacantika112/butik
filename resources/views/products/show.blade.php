@extends('layouts.app')

@section('title', $product->name . ' - Detail Produk Alyora Boutique')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Katalog Produk
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Catat Mutasi Stok
            </a>
            <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Data
            </a>
        </div>
    </div>

    <!-- Product Summary Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-6 pb-6 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 border border-slate-200">
                        {{ $product->sku }}
                    </span>
                    @if($product->category)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/60">
                            {{ $product->category->name }}
                        </span>
                    @endif
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900 font-serif">
                    {{ $product->name }}
                </h1>
                <p class="text-sm text-slate-500 mt-2 max-w-2xl leading-relaxed">
                    {{ $product->description ?: 'Tidak ada deskripsi tambahan untuk produk ini.' }}
                </p>
            </div>

            <!-- Price & Stock Highlights -->
            <div class="flex md:flex-col items-end justify-between md:justify-center gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-100 shrink-0 min-w-[220px]">
                <div>
                    <span class="block text-xs uppercase font-semibold text-slate-400">Harga Jual</span>
                    <span class="text-2xl font-bold text-slate-900 font-serif">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>
                <div class="text-right md:text-left pt-2 md:border-t md:border-slate-200 md:w-full">
                    <span class="block text-xs uppercase font-semibold text-slate-400">Sisa Persediaan</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-xl font-bold {{ $product->stock <= 0 ? 'text-rose-600' : ($product->isLowStock() ? 'text-amber-600' : 'text-emerald-700') }}">
                            {{ $product->stock }} unit
                        </span>
                        @if($product->isLowStock())
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-100 text-amber-800">
                                Stok Kritis (&le; {{ $product->minimum_stock }})
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Relationship Info -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="block text-xs uppercase tracking-wider font-semibold text-slate-400">Kategori Terkait</span>
                <span class="block font-semibold text-slate-800 mt-1">{{ $product->category->name ?? '-' }}</span>
                <span class="block text-xs text-slate-400 mt-0.5">Slug: {{ $product->category->slug ?? '-' }}</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="block text-xs uppercase tracking-wider font-semibold text-slate-400">Batas Minimum</span>
                <span class="block font-semibold text-slate-800 mt-1">{{ $product->minimum_stock }} unit</span>
                <span class="block text-xs text-slate-400 mt-0.5">Alert pemicu status restock</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="block text-xs uppercase tracking-wider font-semibold text-slate-400">Waktu Ditambahkan</span>
                <span class="block font-semibold text-slate-800 mt-1">{{ $product->created_at->format('d M Y, H:i') }}</span>
                <span class="block text-xs text-slate-400 mt-0.5">Update: {{ $product->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>

    <!-- Linked Suppliers (Relasi Many-to-Many Product-Suppliers) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 font-serif">Daftar Supplier / Pemasok Busana</h2>
                <p class="text-xs text-slate-500 mt-0.5">Supplier rekanan terdaftar yang memasok produk ini beserta estimasi harga modal pasokan.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">{{ $product->suppliers->count() }} Pemasok Terhubung</span>
        </div>

        @if($product->suppliers->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($product->suppliers as $sup)
                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-50 transition-colors flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900 text-sm">{{ $sup->name }}</span>
                                @if($sup->pivot->supplier_price)
                                    <span class="text-xs font-semibold font-mono text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200/60">
                                        Modal: Rp {{ number_format($sup->pivot->supplier_price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                            <div class="mt-2 text-xs text-slate-500 space-y-1">
                                @if($sup->contact_person)
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-medium text-slate-600">Kontak:</span> {{ $sup->contact_person }}
                                    </div>
                                @endif
                                @if($sup->phone)
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-medium text-slate-600">Telp:</span> {{ $sup->phone }}
                                    </div>
                                @endif
                                @if($sup->email)
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-medium text-slate-600">Email:</span> {{ $sup->email }}
                                    </div>
                                @endif
                                @if($sup->address)
                                    <div class="flex items-start gap-1.5 text-slate-400">
                                        <span class="font-medium text-slate-600 shrink-0">Alamat:</span> {{ $sup->address }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-xl bg-slate-50 text-center text-xs text-slate-400">
                Belum ada supplier khusus yang ditautkan ke produk ini.
            </div>
        @endif
    </div>

    <!-- Stock Movements History (P4 Business Logic & Transaksi Stok) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 font-serif">Riwayat Mutasi & Transaksi Stok</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pencatatan pergerakan stok barang masuk, keluar, dan penyesuaian opname.</p>
            </div>
            <span class="text-xs font-semibold text-slate-400">{{ $product->stockMovements->count() }} Transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">No. Referensi</th>
                        <th class="px-4 py-3">Jenis Mutasi</th>
                        <th class="px-4 py-3 text-right">Kuantitas</th>
                        <th class="px-4 py-3">Supplier / Pihak Terkait</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($product->stockMovements as $mov)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-500">
                                {{ $mov->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-mono text-xs font-medium text-slate-700">
                                {{ $mov->reference_number ?: '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($mov->type === 'in')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        &darr; Stok Masuk
                                    </span>
                                @elseif($mov->type === 'out')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        &uarr; Stok Keluar
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                        &#8644; Penyesuaian
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right font-bold {{ $mov->type === 'in' ? 'text-emerald-600' : ($mov->type === 'out' ? 'text-rose-600' : 'text-blue-600') }}">
                                {{ $mov->type === 'in' ? '+' : ($mov->type === 'out' ? '-' : '') }}{{ $mov->quantity }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-700">
                                {{ $mov->supplier->name ?? 'Internal Butik' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">
                                {{ $mov->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-400">
                                Belum ada riwayat mutasi stok untuk produk ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
