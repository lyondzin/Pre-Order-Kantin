<div class="mb-10 p-6 rounded-2xl border border-gray-100 bg-white">
    <h4 class="text-sm font-bold text-gray-800 mb-2">Estimasi Waktu</h4>
    <p class="text-sm text-gray-600">
        @if($order->estimated_ready_at)
            Pesanan diperkirakan selesai pukul <b>{{ $order->estimated_ready_at->format('H.i') }}</b>
        @else
            Penjual belum menentukan estimasi.
        @endif
    </p>
    @if($order->isHandledBy(auth()->user()) && ! in_array($order->status, ['completed', 'cancelled']))
        <form method="POST" action="{{ route('orders.estimate', $order) }}" class="mt-3 flex gap-2 items-center">
            @csrf
            <input type="number" name="estimated_minutes" min="1" max="480" required placeholder="Menit dari sekarang" class="rounded-xl border-gray-200 text-sm w-48">
            <button class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl">{{ $order->estimated_ready_at ? 'Perbarui' : 'Set' }} Estimasi</button>
        </form>
        <x-input-error :messages="$errors->get('estimated_minutes')" />
    @endif
</div>