<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\PaymentSetting;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function preOrder(Request $request)
{
    // buang baris qty 0 (form mengirim semua menu)
    $request->merge(['items' => collect($request->input('items', []))
        ->filter(fn ($i) => (int) ($i['quantity'] ?? 0) > 0)->values()->all()]);

    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.menu_id' => 'required|exists:menus,id',
        'items.*.quantity' => 'required|integer|min:1',
        'order_date' => 'required|date|after_or_equal:today',
        'payment_method' => 'required|in:cash,qris',
    ]);

    $user = auth()->user();

    // validasi backend: Cash hanya untuk email Pradita yang sudah terverifikasi
    if ($request->payment_method === 'qris') {
    $sellerIds = Menu::whereIn('id', collect($request->items)->pluck('menu_id'))
        ->pluck('user_id')->unique();

    $hasQris = $sellerIds->count() === 1
        && PaymentSetting::where('user_id', $sellerIds->first())->whereNotNull('qris_path')->exists();

    if ($sellerIds->count() === 1 && ! $hasQris) {
        return back()->withInput()->withErrors([
            'payment_method' => 'Penjual ini belum mengunggah QRIS. Pilih Cash (jika memenuhi syarat) atau hubungi penjual.',
        ]);
    }
}

    DB::beginTransaction();
    try {
        $menus = Menu::whereIn('id', collect($request->items)->pluck('menu_id'))->get()->keyBy('id');

        if ($menus->pluck('user_id')->unique()->count() > 1) {
            throw new \Exception('Satu pesanan hanya boleh berisi menu dari satu penjual.');
        }

        $order = Order::create([
            'user_id' => $user->id,
            'seller_id' => $menus->first()->user_id,
            'order_date' => $request->order_date,
            'status' => 'pending',
            'total_amount' => 0,
        ]);

        $total = 0;
        foreach ($request->items as $item) {
            $menu = $menus[$item['menu_id']];

            if (! $menu->is_available) {
                throw new \Exception("{$menu->name} sedang tidak tersedia.");
            }
            $remaining = $menu->getRemainingQuota($request->order_date);
            if ($remaining < $item['quantity']) {
                throw new \Exception("Kuota untuk {$menu->name} tidak mencukupi. Sisa: {$remaining}");
            }

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
                'subtotal' => $menu->price * $item['quantity'],
            ]);
            $total += $menu->price * $item['quantity'];
        }

        $order->update(['total_amount' => $total]);
        $order->payment()->create([
            'method' => $request->payment_method,
            'status' => $request->payment_method === 'qris' ? 'unpaid' : 'pending',
            'amount' => $total,
        ]);

        DB::commit();
        return redirect()->route('orders.show', $order)->with('success', 'Pre-order berhasil dibuat');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withInput()->with('error', $e->getMessage())
            ->withErrors(['order' => $e->getMessage()]);
    }
}

public function index()
{
    $user = auth()->user();
    $query = Order::with(['user', 'payment'])
        ->withCount(['messages as unread_count' => fn ($q) => $q->whereNull('read_at')->where('sender_id', '!=', $user->id)])
        ->latest();

    if ($user->isSeller()) {
        $query->where(fn ($q) => $q->where('seller_id', $user->id)->orWhere('user_id', $user->id));
    } elseif (! $user->isAdmin()) {
        $query->where('user_id', $user->id);
    }

    $orders = $query->paginate(10);
    return view('orders.index', compact('orders'));
}

public function show(Order $order)
{
    abort_unless($order->canBeViewedBy(auth()->user()), 403);
    $order->load('items.menu', 'payment.proofs', 'seller');
    return view('orders.show', compact('order'));
}

public function update(Request $request, Order $order)
{
    $user = auth()->user();

    if ($order->canBeManagedBy($user)) {
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);
        $order->update(['status' => $request->status]);
        return redirect()->route('orders.show', $order)->with('success', 'Status order diperbarui');
    }

    if ($order->user_id === $user->id && $order->status === 'confirmed') {
        $order->update(['status' => 'completed']);
        return redirect()->route('orders.show', $order)->with('success', 'Order ditandai selesai');
    }

    abort(403);
}

    /**
     * Show the form for creating a new resource.
     */
  public function create(Request $request)
{
    $date = $request->input('date', now()->toDateString());

    $menus = Menu::where('is_available', true)
        ->when($request->filled('menu_id'), fn ($q) => $q->where('id', $request->input('menu_id')))
        ->get()
        ->map(function ($menu) use ($date) {
            $menu->remaining_quota = $menu->getRemainingQuota($date);
            return $menu;
        });

    return view('orders.create', compact('menus', 'date'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // redirect to preOrder for backwards compatibility
        return $this->preOrder($request);
    }

    /**
     * Display the specified resource.
     */
   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
{
    $user = auth()->user();

    if ($order->user_id === $user->id) {
        if (! $order->canBeCancelledByCustomer()) {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan.');
        }
    } elseif (! $user->isAdmin()) {
        abort(403);
    }

    // hapus file bukti bayar (kalau ada) sebelum order dihapus
    $order->payment?->proofs->each(fn ($p) => Storage::disk('local')->delete($p->path));

    $order->delete();

    return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibatalkan.');
}
}
