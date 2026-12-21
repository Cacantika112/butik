<nav class="bg-white/95 backdrop-blur-md border-b border-rose-100/80 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-600 via-pink-600 to-amber-500 flex items-center justify-center text-white shadow-md shadow-rose-500/20 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight bg-gradient-to-r from-rose-900 via-pink-800 to-rose-700 bg-clip-text text-transparent font-serif">
                            ALYORA
                        </span>
                        <span class="block text-[10px] uppercase tracking-widest font-semibold text-rose-500 -mt-1">
                            Boutique Inventory
                        </span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('dashboard') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'bg-rose-50 text-rose-700 font-semibold' : 'text-slate-600 hover:text-rose-600 hover:bg-rose-50/50' }}">
                   <span class="flex items-center gap-1.5">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                       Dashboard
                   </span>
                </a>

                <a href="{{ route('products.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('products.*') ? 'bg-rose-50 text-rose-700 font-semibold' : 'text-slate-600 hover:text-rose-600 hover:bg-rose-50/50' }}">
                   <span class="flex items-center gap-1.5">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                       Daftar Produk
                   </span>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('categories.*') ? 'bg-rose-50 text-rose-700 font-semibold' : 'text-slate-600 hover:text-rose-600 hover:bg-rose-50/50' }}">
                   <span class="flex items-center gap-1.5">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                       Kategori
                   </span>
                </a>

                <a href="{{ route('stock-movements.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('stock-movements.*') ? 'bg-rose-50 text-rose-700 font-semibold' : 'text-slate-600 hover:text-rose-600 hover:bg-rose-50/50' }}">
                   <span class="flex items-center gap-1.5">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                       Mutasi Stok
                   </span>
                </a>
            </div>

            <!-- User Auth & Action Buttons -->
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <!-- User Profile & Role Badge -->
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="w-7 h-7 rounded-lg {{ Auth::user()->isAdmin() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }} flex items-center justify-center font-bold text-xs">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="text-left text-xs leading-tight">
                            <span class="font-semibold text-slate-800 block truncate max-w-[120px]">{{ Auth::user()->name }}</span>
                            @if(Auth::user()->isAdmin())
                                <span class="badge admin text-[10px] font-bold text-rose-700 bg-rose-100/70 px-1.5 py-0.2 rounded">Admin</span>
                            @else
                                <span class="badge staff text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-1.5 py-0.2 rounded">Staff</span>
                            @endif
                        </div>
                    </div>

                    <!-- Fast Actions -->
                    <a href="{{ route('stock-movements.create') }}"
                       class="hidden lg:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Catat Mutasi
                    </a>

                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('products.create') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-gradient-to-r from-rose-600 to-pink-600 text-white shadow-sm hover:from-rose-700 hover:to-pink-700 hover:shadow transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            <span class="hidden sm:inline">Tambah Produk</span>
                            <span class="sm:hidden">+</span>
                        </a>
                    @endif

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="inline-block">
                        @csrf
                        <button type="submit"
                                title="Keluar dari sistem"
                                class="p-2 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-slate-900 text-white hover:bg-slate-800 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Masuk Sistem</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
