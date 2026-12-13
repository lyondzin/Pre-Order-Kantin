@php
    $payment = $order->payment;
    $me = auth()->user();
    $isCustomer = $order->user_id === $me->id;
    $isHandler = $order->isHandledBy($me);
    $badge = ['unpaid' => 'bg-gray-100 text-gray-700', 'pending' => 'bg-amber-100 text-amber-700', 'paid' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-700'];
    $label = ['unpaid' => 'Belum dibayar', 'pending' => 'Menunggu pemeriksaan', 'paid' => 'Lunas', 'rejected' => 'Ditolak'];
    $latest = $payment?->proofs->sortByDesc('id')->first();
@endphp

@if($payment)
<div class="mb-10 p-6 rounded-2xl border border-gray-100 bg-white space-y-4">
    <div class="flex items-center justify-between">
        <h4 class="text-sm font-bold text-gray-800">Pembayaran · {{ strtoupper($payment->method) }}</h4>
        <span class="px-3 py-1 rounded-full text-xs font-black {{ $badge[$payment->status] ?? '' }}">{{ $label[$payment->status] ?? $payment->status }}</span>
    </div>

    @if($payment->status === 'rejected' && $payment->rejection_reason)
        <div class="p-3 bg-red-50 text-red-700 text-sm rounded-xl"><b>Alasan penolakan:</b> {{ $payment->rejection_reason }}</div>
    @endif

    @if($payment->method === 'qris')
        @if($isCustomer && in_array($payment->status, ['unpaid', 'rejected']))
            @if($order->qrisPath())
                <img src="{{ asset('storage/'.$order->qrisPath()) }}" class="w-56 rounded-xl border" alt="QRIS">
                <p class="text-sm text-gray-500">Bayar <b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b>, lalu unggah screenshot bukti pembayaran (JPG/PNG/PDF, maks 2 MB).</p>
                <form method="POST" action="{{ route('payments.proof.store', $order) }}" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-center">
                    @csrf
                    <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="text-sm">
                    <button class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl">Unggah Bukti</button>
                </form>
                <x-input-error :messages="$errors->get('proof')" />
            @else
                <p class="text-sm text-amber-600">Penjual belum mengunggah QRIS. Hubungi penjual lewat chat di bawah.</p>
            @endif
        @endif

        @if($latest && ($isCustomer || $isHandler))
            <a href="{{ route('payments.proof.show', $latest) }}" target="_blank" class="block text-sm font-bold text-indigo-600 hover:underline">
                Lihat bukti terakhir ({{ $latest->original_name }})
            </a>
        @endif

        @if($isHandler && $payment->status === 'pending' && $latest)
            <div class="flex flex-wrap gap-3 items-start">
               <form method="POST" action="{{ route('payments.confirm', $order) }}"
      data-confirm="Konfirmasi pembayaran?"
      data-confirm-text="Pastikan uang sudah masuk. Status akan menjadi Lunas dan pesanan tidak bisa dibatalkan pelanggan."
      data-confirm-button="Ya, konfirmasi">
                </form>
                <form method="POST" action="{{ route('payments.reject', $order) }}" class="flex gap-2"
      data-confirm="Tolak pembayaran ini?"
      data-confirm-text="Pelanggan akan diminta mengunggah ulang bukti pembayaran."
      data-confirm-button="Ya, tolak" data-confirm-tone="danger">
                </form>
            </div>
            <x-input-error :messages="$errors->get('reason')" />
        @endif
    @else
        @if($payment->status === 'pending')
            <p class="text-sm text-gray-500">{{ $isCustomer ? 'Bayar tunai langsung saat mengambil pesanan.' : 'Konfirmasi setelah uang diterima.' }}</p>
            @if($isHandler)
                <form method="POST" action="{{ route('payments.confirm', $order) }}">@csrf
                    <button class="px-5 py-2 bg-green-600 text-white text-sm font-bold rounded-xl">Uang Cash Diterima</button>
                </form>
            @endif
        @endif
    @endif
</div>
@endif