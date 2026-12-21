@extends('layouts.app')

@section('title', 'Masuk ke Sistem - Alyora Boutique')

@section('content')
<div class="login-shell -my-6 sm:-my-8 py-10 sm:py-16 flex items-center justify-center">
    <div class="login-card w-full max-w-md bg-white rounded-2xl shadow-xl border border-rose-100 p-8 sm:p-10 relative overflow-hidden">
        <!-- Accent Top Bar -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-rose-600 via-pink-600 to-amber-500"></div>

        <!-- Brand Icon & Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-rose-600 via-pink-600 to-amber-500 text-white shadow-md shadow-rose-500/20 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold font-serif text-slate-900 tracking-tight">
                Masuk Sistem
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                Gunakan akun <span class="font-semibold text-rose-700">Admin</span> atau <span class="font-semibold text-emerald-700">Staff</span> untuk mengelola inventaris busana Alyora Boutique.
            </p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Username or Email -->
            <div class="field">
                <label for="username" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Username atau Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <input type="text"
                           name="username"
                           id="username"
                           value="{{ old('username') }}"
                           placeholder="admin atau staff"
                           class="w-full pl-10 pr-3.5 py-2.5 text-sm rounded-xl border @error('username') border-rose-300 bg-rose-50/40 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all"
                           required
                           autofocus>
                </div>
                @error('username')
                    <small class="block text-xs text-rose-600 mt-1 font-medium">{{ $message }}</small>
                @enderror
            </div>

            <!-- Password -->
            <div class="field">
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="••••••••"
                           class="w-full pl-10 pr-3.5 py-2.5 text-sm rounded-xl border @error('password') border-rose-300 bg-rose-50/40 text-rose-900 @else border-slate-200 @enderror focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all"
                           required>
                </div>
                @error('password')
                    <small class="block text-xs text-rose-600 mt-1 font-medium">{{ $message }}</small>
                @enderror
            </div>

            <!-- Remember me -->
            <div class="flex items-center justify-between text-xs py-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="rounded text-rose-600 focus:ring-rose-500">
                    <span>Ingat saya di perangkat ini</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white font-semibold text-sm shadow-md shadow-rose-500/20 hover:shadow-lg transition-all duration-200">
                Masuk ke Sistem Inventaris
            </button>
        </form>

        <!-- Akun Demo & Pembedaan Peran (Role Admin vs Staff) -->
        <div class="callout mt-6 p-4 rounded-xl bg-gradient-to-br from-rose-50/70 to-pink-50/60 border border-rose-200/70 text-xs space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="font-bold text-slate-800 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pilihan Akun Uji Coba:
                </span>
                <span class="text-[10px] text-slate-400">Klik untuk auto-fill</span>
            </div>

            <!-- Akun Admin -->
            <button type="button"
                    onclick="fillCredentials('admin', 'password')"
                    class="w-full text-left p-2.5 rounded-lg bg-white/90 hover:bg-white border border-rose-100 flex items-center justify-between group transition-all">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="badge admin px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Administrator</span>
                        <span class="font-semibold text-slate-800">admin</span>
                    </div>
                    <span class="text-[11px] text-slate-500 block mt-0.5">Password: <code class="bg-slate-100 px-1 py-0.5 rounded text-rose-700 font-mono">password</code> &bull; Akses penuh CRUD, Kategori & Mutasi</span>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-rose-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <!-- Akun Staff -->
            <button type="button"
                    onclick="fillCredentials('staff', 'password')"
                    class="w-full text-left p-2.5 rounded-lg bg-white/90 hover:bg-white border border-emerald-100 flex items-center justify-between group transition-all">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="badge staff px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Staff Toko</span>
                        <span class="font-semibold text-slate-800">staff</span>
                    </div>
                    <span class="text-[11px] text-slate-500 block mt-0.5">Password: <code class="bg-slate-100 px-1 py-0.5 rounded text-emerald-700 font-mono">password</code> &bull; Akses operasional lihat stok & catat mutasi</span>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
</div>

<script>
    function fillCredentials(username, password) {
        document.getElementById('username').value = username;
        document.getElementById('password').value = password;
    }
</script>
@endsection
