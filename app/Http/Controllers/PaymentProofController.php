<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentProofController extends Controller
{
    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $payment = $order->payment ?? abort(404);

        if ($payment->method !== 'qris' || ! in_array($payment->status, ['unpaid', 'rejected'])) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate(['proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048']);

        $file = $request->file('proof');
        $payment->proofs()->create([
            'path' => $file->store('payment-proofs', 'local'), // private, tidak bisa diakses via URL
            'original_name' => $file->getClientOriginalName(),
        ]);
        $payment->update(['status' => 'pending', 'rejection_reason' => null]);

        return back()->with('success', 'Bukti pembayaran terkirim, menunggu pemeriksaan penjual.');
    }

    public function show(PaymentProof $proof)
    {
        $order = $proof->payment->order;
        abort_unless($order->isParticipant(auth()->user()), 403);

        return Storage::disk('local')->response($proof->path);
    }
}