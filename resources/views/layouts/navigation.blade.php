@php
    $u = auth()->user();
    $staff = $u->isSeller() || $u->isAdmin();
    $links = [
        ['dashboard', 'Dashboard', 'dashboard'],
        ['menus.index', 'Menu', 'menus.*'],
        ['orders.index', $staff ? 'Pesanan Masuk' : 'Pesanan Saya', 'orders.*'],
    ];
    if ($staff) $links[] = ['settings.qris', 'QRIS', 'settings.*'];
    if ($u->isAdmin()) $links[] = ['users.index', 'Users', 'users.*'];
    $roleLabel = ['admin' => 'Admin', 'seller' => 'Penjual'][$u->role] ?? 'Pelanggan';
@endphp

<nav x-data="{ open: false, menu: false }" class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 grid place-items-center shadow-lg shadow-indigo-200">🍱</span>
                <span class="font-extrabold text-slate-900 tracking-tight">Kantin<span class="text-indigo-600">PO</span></span>
            </a>
            <div class="hidden md:flex items-center gap-1">
                @foreach($links as [$r, $label, $pattern])
                    <a href="{{ route($r) }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs($pattern) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Profil (desktop) --}}
        <div class="hidden md:block relative" @click.outside="menu = false">
            <button @click="menu = !menu" class="flex items-center gap-3 pl-3 pr-2 py-1.5 rounded-2xl hover:bg-slate-100 transition">
                <span class="text-right leading-tight">
                    <span class="block text-sm font-bold text-slate-800">{{ $u->name }}</span>
                    <span class="block text-[10px] font-bold text-indigo-600 uppercase tracking-widest">{{ $roleLabel }}</span>
                </span>
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white grid place-items-center text-sm font-black">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </span>
            </button>
            <div x-show="menu" x-transition x-cloak class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 p-2">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50">Pengaturan Profil</a>
                <form method="POST" action="{{ route('logout') }}"
                      data-confirm="Keluar dari akun?"
                      data-confirm-text="Kamu perlu login dan memasukkan kode OTP lagi untuk masuk kembali."
                      data-confirm-button="Ya, keluar" data-confirm-tone="danger">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50">Keluar</button>
                </form>
            </div>
        </div>

        {{-- Hamburger (mobile) --}}
        <button @click="open = !open" class="md:hidden p-2 rounded-xl hover:bg-slate-100">
            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Menu mobile --}}
    <div x-show="open" x-cloak class="md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1">
        @foreach($links as [$r, $label, $pattern])
            <a href="{{ route($r) }}"
               class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs($pattern) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">
                {{ $label }}
            </a>
        @endforeach
        <div class="pt-3 mt-2 border-t border-slate-100">
            <p class="px-4 text-sm font-bold text-slate-800">{{ $u->name }}</p>
            <p class="px-4 text-xs text-slate-400 mb-2">{{ $u->email }}</p>
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600">Pengaturan Profil</a>
            <form method="POST" action="{{ route('logout') }}"
                  data-confirm="Keluar dari akun?"
                  data-confirm-text="Kamu perlu login dan memasukkan kode OTP lagi untuk masuk kembali."
                  data-confirm-button="Ya, keluar" data-confirm-tone="danger">
                @csrf
                <button class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-rose-600">Keluar</button>
            </form>
        </div>
    </div>
</nav>