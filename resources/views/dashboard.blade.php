@extends('layouts.app')

@section('title', 'Dashboard Inventaris - Alyora Boutique')

@section('content')
<div class="space-y-8">
    <!-- Hero / Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-rose-900 via-pink-900 to-slate-900 rounded-3xl p-6 sm:p-10 text-white shadow-xl shadow-rose-950/10">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-500/20 text-rose-200 border border-rose-400/30 backdrop-blur mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Sistem Informasi Inventaris Butik Aktif
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight font-serif text-white">
                Selamat Datang di Alyora Boutique
            </h1>
            <p class="text-rose-100/90 text-sm sm:text-base mt-2 leading-relaxed">
                Kelola persediaan busana muslimah, pantau pergerakan stok barang, dan monitor peringatan stok kritis secara terpusat dengan arsitektur Laravel MVC.
            </p>
            <div class="flex flex-wrap items-center gap-3 mt-6">
                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold shadow-lg shadow-rose-500/30 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Produk Baru
                </a>
                <a href="{{ route('stock-movements.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-semibold border border-white/20 backdrop-blur transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Catat Mutasi Stok
                </a>
            </div>
        </div>

        <!-- Decorative background shapes -->
        <div class="absolute -right-10 -bottom-10 w-80 h-80 rounded-full bg-gradient-to-tr from-pink-600/30 to-amber-500/20 blur-3xl pointer-events-none"></div>
    </div>

    <!-- 4 Key Inventory Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- Total Produk -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <span class="block text-xs uppercase font-semibold text-slate-500 tracking-wider">Total Model Produk</span>
                <span class="text-3xl font-bold text-slate-900 mt-1 font-serif block">{{ $totalProducts }}</span>
                <span class="text-xs text-rose-600 font-medium mt-0.5 block">Di {{ $totalCategories }} kategori busana</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>

        <!-- Total Unit Stok Fisik -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <span class="block text-xs uppercase font-semibold text-slate-500 tracking-wider">Total Fisik Stok</span>
                <span class="text-3xl font-bold text-slate-900 mt-1 font-serif block">{{ number_format($totalStockUnits, 0, ',', '.') }}</span>
                <span class="text-xs text-emerald-600 font-medium mt-0.5 block">Unit pakaian siap jual</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </div>
        </div>

        <!-- Nilai Aset Inventaris -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <span class="block text-xs uppercase font-semibold text-slate-500 tracking-wider">Estimasi Nilai Stok</span>
                <span class="text-2xl font-bold text-slate-900 mt-1 font-serif block">Rp {{ number_format($totalInventoryValue / 1000000, 1, ',', '.') }} jt</span>
                <span class="text-xs text-slate-400 font-medium mt-0.5 block">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Peringatan Stok Kritis (Business Rule P4) -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <span class="block text-xs uppercase font-semibold text-slate-500 tracking-wider">Stok Kritis / Habis</span>
                <span class="text-3xl font-bold text-rose-600 mt-1 font-serif block">{{ $lowStockProducts->count() }}</span>
                <span class="text-xs text-rose-500 font-medium mt-0.5 block">{{ $outOfStockCount }} barang stok 0</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </div>

    <!-- Section 2: Low Stock Alert & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Stock Alert Box (P4 Business Rule) -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h2 class="font-bold text-slate-900 font-serif flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                        Peringatan Stok Kritis
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Produk yang persediaannya telah mencapai atau di bawah batas minimum.</p>
                </div>
                <a href="{{ route('products.index', ['stock_status' => 'low']) }}" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($lowStockProducts as $low)
                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-rose-50/50 border border-rose-100">
                        <div>
                            <span class="font-semibold text-slate-900 text-sm block">{{ $low->name }}</span>
                            <div class="flex items-center gap-2 text-xs text-slate-500 mt-0.5">
                                <span class="font-mono">{{ $low->sku }}</span>
                                <span>&bull;</span>
                                <span>{{ $low->category->name ?? 'Tanpa Kategori' }}</span>
                            </div>
                        </div>
                        <div class="text-right flex items-center gap-3">
                            <div>
                                <span class="block text-xs font-bold {{ $low->stock <= 0 ? 'text-rose-600' : 'text-amber-700' }}">
                                    {{ $low->stock }} unit tersisa
                                </span>
                                <span class="block text-[10px] text-slate-400">Min: {{ $low->minimum_stock }}</span>
                            </div>
                            <a href="{{ route('stock-movements.create', ['product_id' => $low->id]) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-colors">
                                Restock
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">
                        Semua persediaan produk berada di atas batas minimum stok.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Stock Movements Box -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h2 class="font-bold text-slate-900 font-serif">Aktivitas Mutasi Terakhir</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Riwayat 8 transaksi pergerakan stok barang terbaru.</p>
                </div>
                <a href="{{ route('stock-movements.index') }}" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($recentMovements as $rec)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold {{ $rec->type === 'in' ? 'bg-emerald-100 text-emerald-700' : ($rec->type === 'out' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-700') }}">
                                {{ $rec->type === 'in' ? '+' : ($rec->type === 'out' ? '-' : '~') }}
                            </span>
                            <div>
                                <span class="font-semibold text-slate-800 block">{{ $rec->product->name ?? 'Produk' }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $rec->created_at->diffForHumans() }} &bull; {{ $rec->reference_number ?: 'Tanpa Dokumen' }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold {{ $rec->type === 'in' ? 'text-emerald-600' : ($rec->type === 'out' ? 'text-rose-600' : 'text-blue-600') }}">
                                {{ $rec->type === 'in' ? '+' : ($rec->type === 'out' ? '-' : '') }}{{ $rec->quantity }} unit
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">
                        Belum ada aktivitas mutasi stok.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
