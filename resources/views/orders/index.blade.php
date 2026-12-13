<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? 'Kelola' : 'Riwayat' }}</p>
        <h2 class="text-2xl font-extrabold text-slate-900">
            {{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? 'Pesanan Masuk' : 'Pesanan Saya' }}
        </h2>
    </x-slot>

    @php
        $showCustomer = auth()->user()->isAdmin() || auth()->user()->isSeller();
        $statusMap = [
            'pending' => ['Menunggu', 'bg-amber-50 text-amber-700 ring-amber-200', 'bg-amber-500'],
            'confirmed' => ['Diproses', 'bg-blue-50 text-blue-700 ring-blue-200', 'bg-blue-500'],
            'completed' => ['Selesai', 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'bg-emerald-500'],
            'cancelled' => ['Dibatalkan', 'bg-rose-50 text-rose-700 ring-rose-200', 'bg-rose-500'],
        ];
        $payMap = [
            'unpaid' => ['Belum bayar', 'bg-slate-100 text-slate-600'],
            'pending' => ['Menunggu', 'bg-amber-100 text-amber-700'],
            'paid' => ['Lunas', 'bg-emerald-100 text-emerald-700'],
            'rejected' => ['Ditolak', 'bg-rose-100 text-rose-700'],
        ];
    @endphp

    <div class="py-8" x-data="{ f: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-bold">{{ session('error') }}</div>
            @endif

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'Semua', 'pending' => 'Menunggu', 'confirmed' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
                    <button type="button" @click="f = '{{ $key }}'"
                            :class="f === '{{ $key }}' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition">{{ $label }}</button>
                @endforeach
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-slate-50/70 text-left text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="px-6 py-4">Order</th>
                                @if($showCustomer)<th class="px-6 py-4">Pelanggan</th>@endif
                                <th class="px-6 py-4">Tanggal Ambil</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Pembayaran</th>
                                <th class="px-6 py-4 text-right">Total</th>
                                <th class="px-6 py-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($orders as $order)
                                @php
                                    [$sLabel, $sClass, $sDot] = $statusMap[$order->status] ?? [$order->status, 'bg-slate-50 text-slate-600 ring-slate-200', 'bg-slate-400'];
                                    $pay = $order->payment;
                                @endphp
                                <tr x-show="f === 'all' || f === '{{ $order->status }}'" class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-extrabold text-indigo-600">#{{ $order->id }}</td>

                                    @if($showCustomer)
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white grid place-items-center text-xs font-black">
                                                    {{ strtoupper(substr($order->user->name, 0, 2)) }}
                                                </span>
                                                <span class="text-sm font-semibold text-slate-700">{{ $order->user->name }}</span>
                                            </div>
                                        </td>
                                    @endif

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-600">
                                        {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold ring-1 {{ $sClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $sDot }}"></span>{{ $sLabel }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($pay)
                                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">{{ $pay->method }}</span><br>
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $payMap[$pay->status][1] ?? 'bg-slate-100 text-slate-600' }}">
                                                {{ $payMap[$pay->status][0] ?? $pay->status }}
                                            </span>
                                        @else
                                            <span class="text-slate-300">-</span>
                                        @endif
                                        @if($order->unread_count > 0)
                                            <span class="ms-1 px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-bold">💬 {{ $order->unread_count }}</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right font-extrabold text-slate-900">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-bold transition">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $showCustomer ? 7 : 6 }}" class="px-6 py-16 text-center">
                                        <p class="text-5xl">📭</p>
                                        <p class="mt-2 font-bold text-slate-500">Belum ada pesanan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>