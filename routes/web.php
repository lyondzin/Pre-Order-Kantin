<?php

use App\Http\Controllers\{MenuController, MessageController, OrderController, OrderEstimateController,
    PaymentController, PaymentProofController, ProfileController, QrisSettingController, UserController};
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

Route::get('/dashboard', function () {
    $u = auth()->user();
    $orders = \App\Models\Order::query()
        ->when($u->isSeller(), fn ($q) => $q->where('seller_id', $u->id))
        ->when(! $u->isSeller() && ! $u->isAdmin(), fn ($q) => $q->where('user_id', $u->id));
    $ids = (clone $orders)->select('id');

    $stats = [
        'orders' => (clone $orders)->count(),
        // penjual/admin: bukti yg perlu diperiksa | pelanggan: pesanan yg perlu bayar/unggah ulang
        'action' => \App\Models\Payment::whereIn('order_id', $ids)
            ->whereIn('status', ($u->isSeller() || $u->isAdmin()) ? ['pending'] : ['unpaid', 'rejected'])->count(),
        'unread' => \App\Models\Message::whereIn('order_id', $ids)
            ->whereNull('read_at')->where('sender_id', '!=', $u->id)->count(),
    ];
    return view('dashboard', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('menus', MenuController::class);
    Route::get('/menu-available', [MenuController::class, 'available'])->name('menus.available');

    Route::resource('orders', OrderController::class);
    Route::post('/orders/pre-order', [OrderController::class, 'preOrder'])->name('orders.pre-order');

    Route::post('/orders/{order}/payment/proof', [PaymentProofController::class, 'store'])->name('payments.proof.store');
    Route::get('/payment-proofs/{proof}', [PaymentProofController::class, 'show'])->name('payments.proof.show');
    Route::post('/orders/{order}/payment/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm');
    Route::post('/orders/{order}/payment/reject', [PaymentController::class, 'reject'])->name('payments.reject');
    Route::post('/orders/{order}/estimate', [OrderEstimateController::class, 'update'])->name('orders.estimate');

    Route::get('/orders/{order}/messages', [MessageController::class, 'index'])->name('orders.messages');
    Route::post('/orders/{order}/messages', [MessageController::class, 'store']);

    Route::get('/settings/qris', [QrisSettingController::class, 'edit'])->name('settings.qris');
    Route::post('/settings/qris', [QrisSettingController::class, 'update'])->name('settings.qris.update');

    Route::resource('users', UserController::class)->middleware(AdminMiddleware::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';