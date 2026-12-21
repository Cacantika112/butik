@extends('layouts.app')

@section('title', 'Mutasi & Transaksi Stok - Alyora Boutique')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Kontrol Persediaan</span>
                <span class="text-xs text-slate-400">&bull; Total: {{ $movements->total() }} Catatan Transaksi</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 mt-1 font-serif">
                Mutasi & Transaksi Stok
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Pencatatan real-time arus persediaan barang masuk (in), barang keluar (out), dan opname penyesuaian.
            </p>
        </div>
        <div>
            <a href="{{ route('stock-movements.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-medium text-sm shadow-sm hover:shadow transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Catat Mutasi Stok Baru
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80">
        <form method="GET" action="{{ route('stock-movements.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 items-end">
            <div>
                <label for="type" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Jenis Mutasi</label>
                <select name="type" id="type" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all bg-white">
                    <option value="">Semua Jenis Mutasi</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>&darr; Stok Masuk (In)</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>&uarr; Stok Keluar (Out)</option>
                    <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>&#8644; Penyesuaian Opname</option>
                </select>
            </div>

            <div>
                <label for="product_id" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Produk Terkait</label>
                <select name="product_id" id="product_id" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all bg-white">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} ({{ $p->sku }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-xl transition-all shadow-sm">
                    Filter Mutasi
                </button>
                @if(request()->hasAny(['type', 'product_id']))
                    <a href="{{ route('stock-movements.index') }}" class="px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Waktu Transaksi</th>
                        <th class="px-6 py-4">No. Dokumen Ref</th>
                        <th class="px-6 py-4">Produk Busana</th>
                        <th class="px-6 py-4">Jenis Transaksi</th>
                        <th class="px-6 py-4 text-right">Kuantitas</th>
                        <th class="px-6 py-4">Supplier / Mitra</th>
                        <th class="px-6 py-4">Catatan Operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $m)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500">
                                {{ $m->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-medium text-slate-800">
                                {{ $m->reference_number ?: '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($m->product)
                                    <a href="{{ route('products.show', $m->product) }}" class="font-semibold text-slate-900 hover:text-rose-600 transition-colors block">
                                        {{ $m->product->name }}
                                    </a>
                                    <span class="text-xs font-mono text-slate-400">{{ $m->product->sku }}</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Produk telah dihapus</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($m->type === 'in')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        &darr; Stok Masuk
                                    </span>
                                @elseif($m->type === 'out')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        &uarr; Stok Keluar
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                        &#8644; Penyesuaian
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold {{ $m->type === 'in' ? 'text-emerald-600' : ($m->type === 'out' ? 'text-rose-600' : 'text-blue-600') }}">
                                {{ $m->type === 'in' ? '+' : ($m->type === 'out' ? '-' : '') }}{{ $m->quantity }} unit
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-700">
                                {{ $m->supplier->name ?? 'Internal Butik' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 max-w-xs truncate">
                                {{ $m->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                Belum ada catatan mutasi stok yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
            <div class="px-6 py-4 bg-slate-50/75 border-t border-slate-200">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
