@extends('layouts.app')

@section('title', 'Manajemen Kategori - Alyora Boutique')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Master Data</span>
                <span class="text-xs text-slate-400">&bull; {{ $categories->count() }} Kategori Terdaftar</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 mt-1 font-serif">
                Kategori Produk Busana
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Kelola kelompok pakaian butik untuk klasifikasi produk dan kemudahan filter inventaris.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Kategori (Khusus Admin) -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 h-fit">
            @if(Auth::check() && Auth::user()->isAdmin())
                <h2 class="text-lg font-bold text-slate-900 font-serif mb-1">Tambah Kategori Baru</h2>
                <p class="text-xs text-slate-500 mb-5">Tambahkan kategori busana baru ke sistem inventaris.</p>

                <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Kategori <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Kaftan & Dress Pesta"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('name') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all"
                               required>
                        @error('name')
                            <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Deskripsi Singkat
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="3"
                                  placeholder="Keterangan singkat mengenai kategori ini..."
                                  class="w-full px-3.5 py-2.5 text-sm rounded-xl border @error('description') border-rose-300 bg-rose-50/30 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all">{{ old('description') }}</textarea>
                        @error('description')
                            <small class="block text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white font-semibold text-sm shadow-sm hover:shadow transition-all duration-200">
                        Simpan Kategori
                    </button>
                </form>
            @else
                <div class="p-2 text-center space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Akses Khusus Administrator</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Anda saat ini masuk sebagai <span class="badge staff text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Staff Toko</span>. Penambahan dan penghapusan master kategori dikelola oleh Administrator.
                    </p>
                </div>
            @endif
        </div>

        <!-- Tabel Daftar Kategori -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 font-serif">Daftar Kategori Aktif</h2>
                <span class="text-xs text-slate-400">Relationship: Category hasMany Product</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Nama Kategori</th>
                            <th class="px-6 py-3.5">Slug URL</th>
                            <th class="px-6 py-3.5 text-center">Jumlah Produk</th>
                            <th class="px-6 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-900 block">{{ $category->name }}</span>
                                    @if($category->description)
                                        <span class="text-xs text-slate-400 block mt-0.5">{{ $category->description }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-500">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors">
                                        {{ $category->products_count }} produk
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if(Auth::check() && Auth::user()->isAdmin())
                                        <form action="{{ route('categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus kategori {{ $category->name }}?');"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors"
                                                    title="Hapus Kategori (Admin)"
                                                    {{ $category->products_count > 0 ? 'disabled' : '' }}>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 font-mono">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-xs text-slate-400">
                                    Belum ada kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
