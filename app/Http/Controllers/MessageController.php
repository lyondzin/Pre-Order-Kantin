<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Order $order)
    {
        $user = auth()->user();
        abort_unless($order->isParticipant($user), 403);

        // pesan lawan bicara ditandai sudah dibaca
        $order->messages()->where('sender_id', '!=', $user->id)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json($order->messages()->orderBy('id')->get()->map(fn ($m) => [
            'id' => $m->id,
            'body' => $m->body,
            'mine' => $m->sender_id === $user->id,
            'time' => $m->created_at->format('H:i'),
            'read' => $m->read_at !== null,
        ]));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->isParticipant(auth()->user()), 403);
        $data = $request->validate(['body' => 'required|string|max:1000']);

        $order->messages()->create(['sender_id' => auth()->id(), 'body' => $data['body']]);

        return response()->json(['ok' => true], 201);
    }
}