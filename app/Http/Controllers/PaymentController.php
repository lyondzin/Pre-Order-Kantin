<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function confirm(Order $order)
    {
        abort_unless($order->isHandledBy(auth()->user()), 403);
        $payment = $order->payment ?? abort(404);

        if ($payment->status === 'paid') {
            return back();
        }
        if ($payment->method === 'qris' && ! ($payment->status === 'pending' && $payment->proofs()->exists())) {
            return back()->with('error', 'Bukti pembayaran QRIS belum ada.');
        }

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_by' => auth()->id(),
            'rejection_reason' => null,
        ]);
        return back()->with('success', 'Pembayaran dikonfirmasi (Paid).');
    }

    public function reject(Request $request, Order $order)
    {
        abort_unless($order->isHandledBy(auth()->user()), 403);
        $payment = $order->payment ?? abort(404);

        if ($payment->method !== 'qris' || $payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini tidak bisa ditolak.');
        }

        $data = $request->validate(['reason' => 'required|string|max:500']);
        $payment->update(['status' => 'rejected', 'rejection_reason' => $data['reason']]);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}