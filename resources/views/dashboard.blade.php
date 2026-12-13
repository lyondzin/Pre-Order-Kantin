<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">{{ now()->format('d M Y') }}</p>
        <h2 class="text-2xl font-extrabold text-slate-900">Dashboard</h2>
    </x-slot>

    @php
        $user = Auth::user();
        $staff = $user->isSeller() || $user->isAdmin();

        $statCards = [
            [$staff ? 'Pesanan Masuk' : 'Pesanan Saya', $stats['orders'], '📦', 'bg-indigo-50', 'text-slate-900'],
            [$staff ? 'Bukti Perlu Diperiksa' : 'Perlu Dibayar', $stats['action'], '💳', 'bg-amber-50', 'text-amber-600'],
            ['Chat Belum Dibaca', $stats['unread'], '💬', 'bg-emerald-50', 'text-emerald-600'],
        ];

        $cards = [
            [route('menus.index'), 'Katalog Menu', 'Lihat dan pesan menu hari ini', '🍽️', 'bg-indigo-50'],
            [route('orders.index'), $staff ? 'Pesanan Masuk' : 'Riwayat Pesanan', $staff ? 'Periksa pembayaran, atur estimasi, balas chat' : 'Cek status, pembayaran, dan chat', '📋', 'bg-violet-50'],
        ];
        if ($user->isSeller()) $cards[] = [route('menus.index', ['mine' => 1]), 'Dagangan Saya', 'Tambah menu dan atur stok harian', '🏪', 'bg-amber-50'];
        if ($staff) $cards[] = [route('settings.qris'), 'Atur QRIS', 'Unggah atau ganti gambar QRIS', '📲', 'bg-rose-50'];
        if ($user->isAdmin()) $cards[] = [route('users.index'), 'Manajemen Users', 'Tambah dan kelola pengguna', '👥', 'bg-emerald-50'];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold">{{ session('success') }}</div>
            @endif

            {{-- Hero --}}
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-8 sm:p-10 text-white shadow-xl shadow-indigo-200">
                <div class="absolute -right-10 -top-10 w-64 h-64 rounded-full bg-white/10"></div>
                <div class="absolute right-24 -bottom-16 w-48 h-48 rounded-full bg-white/10"></div>
                <p class="relative text-indigo-200 text-sm font-semibold">Selamat datang kembali 👋</p>
                <h3 class="relative text-3xl sm:text-4xl font-extrabold mt-1">{{ $user->name }}</h3>
                <p class="relative mt-3 text-indigo-100 max-w-xl">
                    {{ $staff ? 'Pantau pesanan masuk, periksa pembayaran, dan kelola dagangan Anda hari ini.' : 'Pesan makanan favoritmu dan pantau statusnya langsung dari sini.' }}
                </p>
                <div class="relative mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('menus.index') }}" class="px-5 py-2.5 rounded-xl bg-white text-indigo-700 text-sm font-bold hover:bg-indigo-50 transition">Lihat Menu</a>
                    <a href="{{ route('orders.index') }}" class="px-5 py-2.5 rounded-xl bg-white/15 text-white text-sm font-bold hover:bg-white/25 transition">Pesanan</a>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach($statCards as [$label, $value, $icon, $bg, $tone])
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 flex items-center gap-4">
                        <span class="w-14 h-14 rounded-2xl grid place-items-center text-2xl {{ $bg }}">{{ $icon }}</span>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $label }}</p>
                            <p class="text-3xl font-extrabold {{ $tone }}">{{ $value }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Aksi cepat --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($cards as [$url, $title, $desc, $icon, $bg])
                    <a href="{{ $url }}" class="group flex items-center gap-4 p-5 bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition">
                        <span class="w-12 h-12 rounded-2xl grid place-items-center text-2xl {{ $bg }}">{{ $icon }}</span>
                        <span class="flex-1">
                            <span class="block font-bold text-slate-900">{{ $title }}</span>
                            <span class="block text-sm text-slate-500">{{ $desc }}</span>
                        </span>
                        <span class="text-slate-300 group-hover:text-indigo-600 group-hover:translate-x-1 transition">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>