<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderEstimateController extends Controller
{
    public function update(Request $request, Order $order)
    {
        abort_unless($order->isHandledBy(auth()->user()), 403);

        $data = $request->validate([
            'estimated_minutes' => 'required|integer|min:1|max:480',
        ]);

        $order->update([
            'estimated_ready_at' => now()->addMinutes((int) $data['estimated_minutes']),
        ]);

        return back()->with('success', 'Estimasi waktu diperbarui.');
    }
}