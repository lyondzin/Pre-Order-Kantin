<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('orders.index') }}" class="w-10 h-10 grid place-items-center rounded-xl bg-white border border-slate-200 hover:bg-slate-50 transition">←</a>
            <div>
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Rincian Pesanan</p>
                <h2 class="text-2xl font-extrabold text-slate-900">Order #{{ $order->id }}</h2>
            </div>
        </div>
    </x-slot>

    @php
        $me = auth()->user();
        $canManage = $order->canBeManagedBy($me);
        $isOwner = $order->user_id === $me->id;
        $steps = ['pending' => 'Dipesan', 'confirmed' => 'Diproses', 'completed' => 'Selesai'];
        $idx = array_search($order->status, array_keys($steps));
        $idx = $idx === false ? 0 : $idx;
        $cancelled = $order->status === 'cancelled';
    @endphp

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-bold">{{ session('error') }}</div>
            @endif

            {{-- Ringkasan --}}
            <div class="rounded-3xl bg-gradient-to-br from-indigo-600 to-violet-700 text-white p-6 sm:p-8 shadow-xl shadow-indigo-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest">Tanggal Ambil</p>
                    <p class="text-2xl font-extrabold">{{ \Carbon\Carbon::parse($order->order_date)->format('d F Y') }}</p>
                    <p class="text-indigo-100 text-sm mt-1">Penjual: <b>{{ $order->seller->name ?? 'Kantin' }}</b></p>
                </div>
                <div class="sm:text-right">
                    <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest">Total</p>
                    <p class="text-3xl font-extrabold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Stepper status --}}
            @if($cancelled)
                <div class="rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 px-5 py-4 text-sm font-bold">❌ Pesanan ini dibatalkan.</div>
            @else
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-start">
                        @foreach($steps as $key => $label)
                            @php $done = $loop->index <= $idx; @endphp
                            <div class="flex items-start {{ $loop->last ? '' : 'flex-1' }}">
                                <div class="flex flex-col items-center">
                                    <span class="w-10 h-10 rounded-full grid place-items-center text-sm font-black {{ $done ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-slate-100 text-slate-400' }}">
                                        {{ $done ? '✓' : $loop->iteration }}
                                    </span>
                                    <span class="mt-2 text-xs font-bold {{ $done ? 'text-indigo-700' : 'text-slate-400' }}">{{ $label }}</span>
                                </div>
                                @unless($loop->last)
                                    <div class="flex-1 h-1 mt-4 mx-3 rounded-full {{ $loop->index < $idx ? 'bg-indigo-600' : 'bg-slate-100' }}"></div>
                                @endunless
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid lg:grid-cols-3 gap-6">

                {{-- Kiri: item & chat --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h3 class="font-extrabold text-slate-900">Daftar Item</h3>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <div class="px-6 py-4 flex items-center gap-4">
                                    <span class="w-12 h-12 rounded-2xl bg-indigo-50 grid place-items-center text-xl overflow-hidden">
                                        @if($item->menu->image)
                                            <img src="{{ asset('storage/'.$item->menu->image) }}" class="w-full h-full object-cover" alt="">
                                        @else 🍽️ @endif
                                    </span>
                                    <div class="flex-1">
                                        <p class="font-bold text-slate-900">{{ $item->menu->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <p class="font-extrabold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                        <div class="px-6 py-4 bg-slate-50/70 flex justify-between items-center">
                            <span class="text-xs font-extrabold text-slate-400 uppercase tracking-widest">Total</span>
                            <span class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($order->isParticipant($me))
                        @include('orders._chat')
                    @endif
                </div>

                {{-- Kanan: kontrol, pembayaran, estimasi --}}
                <div class="space-y-6">

                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                        <h3 class="font-extrabold text-slate-900 mb-3">Status Pesanan</h3>
                        @if($canManage)
                            <form action="{{ route('orders.update', $order) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <select name="status" class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-700 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="pending" @selected($order->status == 'pending')>Pending</option>
                                    <option value="confirmed" @selected($order->status == 'confirmed')>Confirmed</option>
                                    <option value="completed" @selected($order->status == 'completed')>Completed</option>
                                    <option value="cancelled" @selected($order->status == 'cancelled')>Cancelled</option>
                                </select>
                                <button class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition">Simpan Status</button>
                            </form>
                        @elseif($isOwner && $order->status == 'confirmed')
                            <form action="{{ route('orders.update', $order) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">Pesanan Sudah Diterima</button>
                            </form>
                        @else
                            <p class="text-sm text-slate-400">Tidak ada aksi untuk status ini.</p>
                        @endif
                    </div>

                    @include('orders._payment')
                    @include('orders._estimate')

                    @if($isOwner && $order->status === 'pending')
                        @if($order->canBeCancelledByCustomer())
                            <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                    data-confirm="Batalkan pesanan ini?"
      data-confirm-text="Pesanan akan dihapus dan stok dikembalikan. Tindakan ini tidak bisa diurungkan."
      data-confirm-button="Ya, batalkan" data-confirm-tone="danger">
                                @csrf
                                @method('DELETE')
                                <button class="w-full py-3 rounded-2xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-sm font-bold transition">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        @else
                            <div class="rounded-2xl bg-slate-100 text-slate-500 text-xs font-semibold px-4 py-3">
                                🔒 Pesanan yang sudah dibayar tidak dapat dibatalkan.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>