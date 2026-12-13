<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @php
        $onlyMine = $onlyMine ?? false;
        $user = auth()->user();
        $canAdd = $user->isAdmin() || $user->isSeller();
        $emoji = ['makanan' => '🍛', 'minuman' => '🥤', 'snack' => '🍟'];
    @endphp

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Katalog</p>
                <h2 class="text-2xl font-extrabold text-slate-900">Daftar Menu</h2>
            </div>
            @if($canAdd)
                <a href="{{ route('menus.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-lg shadow-indigo-200 transition">
                    <span class="text-lg leading-none">+</span> Tambah Menu
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8" x-data="{ cat: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold">{{ session('success') }}</div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                {{-- Filter kategori --}}
                <div class="flex flex-wrap gap-2">
                    @foreach(['all' => 'Semua', 'makanan' => '🍛 Makanan', 'minuman' => '🥤 Minuman', 'snack' => '🍟 Snack'] as $key => $label)
                        <button type="button" @click="cat = '{{ $key }}'"
                                :class="cat === '{{ $key }}' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                                class="px-4 py-2 rounded-xl text-sm font-bold transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Tab penjual --}}
                @if($user->isSeller())
                    <div class="inline-flex rounded-2xl bg-white border border-slate-200 p-1 text-sm font-bold">
                        <a href="{{ route('menus.index') }}" class="px-4 py-2 rounded-xl {{ ! $onlyMine ? 'bg-indigo-600 text-white' : 'text-slate-500 hover:text-indigo-600' }}">Semua Menu</a>
                        <a href="{{ route('menus.index', ['mine' => 1]) }}" class="px-4 py-2 rounded-xl {{ $onlyMine ? 'bg-indigo-600 text-white' : 'text-slate-500 hover:text-indigo-600' }}">Menu Saya</a>
                    </div>
                @endif
            </div>

            @if($menus->isEmpty())
                <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-16 text-center">
                    <p class="text-5xl">🍽️</p>
                    <p class="mt-3 font-bold text-slate-700">Belum ada menu.</p>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($menus as $menu)
                    @php
                        $remaining = $menu->getRemainingQuota();
                        $quota = max((int) $menu->daily_quota, 1);
                        $pct = min(100, max(0, round($remaining / $quota * 100)));
                        $closed = ! $menu->is_available;
                        $soldOut = $remaining <= 0;
                        $barColor = $pct > 50 ? 'bg-emerald-500' : ($pct > 20 ? 'bg-amber-500' : 'bg-rose-500');
                    @endphp

                    <div x-show="cat === 'all' || cat === '{{ $menu->category }}'" x-transition
                         class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition overflow-hidden flex flex-col">

                        <a href="{{ route('menus.show', $menu) }}" class="relative block aspect-[4/3] bg-gradient-to-br from-indigo-50 to-violet-50 overflow-hidden">
                            @if($menu->image)
                                <img src="{{ asset('storage/'.$menu->image) }}" alt="{{ $menu->name }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500 {{ ($closed || $soldOut) ? 'grayscale opacity-70' : '' }}">
                            @else
                                <div class="w-full h-full grid place-items-center text-6xl">{{ $emoji[$menu->category] ?? '🍽️' }}</div>
                            @endif

                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">
                                {{ $menu->category }}
                            </span>
                            @if($closed)
                                <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-slate-900 text-white text-[10px] font-extrabold uppercase">Ditutup</span>
                            @elseif($soldOut)
                                <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase">Habis</span>
                            @endif
                        </a>

                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-extrabold text-slate-900 leading-snug">{{ $menu->name }}</h3>
                            <p class="text-xs font-semibold text-slate-400 mt-0.5">oleh {{ $menu->seller->name ?? 'Kantin' }}</p>
                            @if($menu->description)
                                <p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ $menu->description }}</p>
                            @endif

                            <p class="mt-4 text-2xl font-extrabold text-indigo-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>

                            <div class="mt-3">
                                <div class="flex justify-between text-[11px] font-bold text-slate-400 mb-1">
                                    <span>Sisa stok hari ini</span>
                                    <span class="text-slate-600">{{ max($remaining, 0) }} / {{ $menu->daily_quota }}</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2 mt-auto">
                                @if($closed || $soldOut)
                                    <span class="flex-1 text-center px-4 py-2.5 rounded-xl bg-slate-100 text-slate-400 text-sm font-bold cursor-not-allowed">
                                        {{ $closed ? 'Ditutup' : 'Habis' }}
                                    </span>
                                @else
                                    <a href="{{ route('orders.create', ['menu_id' => $menu->id]) }}"
                                       class="flex-1 text-center px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition">
                                        Pre-Order
                                    </a>
                                @endif

                                @can('update', $menu)
                                    <a href="{{ route('menus.edit', $menu) }}" title="Edit"
                                       class="w-10 h-10 grid place-items-center rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-600 transition">✏️</a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" title="Hapus"
                                                class="btn-delete w-10 h-10 grid place-items-center rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition">🗑️</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $menus->links() }}</div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
                const form = this.closest('.delete-form');
                Swal.fire({
                    title: 'Hapus menu ini?',
                    text: 'Data menu akan dihapus permanen.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4f46e5',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then(r => { if (r.isConfirmed) form.submit(); });
            });
        });
    });
    </script>
</x-app-layout>