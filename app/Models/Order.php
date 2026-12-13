<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'seller_id',
        'order_date',
        'status',
        'total_amount',
        'estimated_ready_at',
    ];

    protected $casts = [
        'estimated_ready_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Penjual terkait pesanan ini.
     * Kalau pesanan tidak punya penjual (menu lama buatan admin), admin yang menangani.
     * Dipakai untuk: konfirmasi pembayaran, estimasi, bukti bayar, chat.
     */
    public function isHandledBy(User $user): bool
    {
        return $this->seller_id
            ? ($user->isSeller() && $this->seller_id === $user->id)
            : $user->isAdmin();
    }

    /**
     * Boleh mengubah status pesanan: admin (semua pesanan) atau penjual terkait.
     */
    public function canBeManagedBy(User $user): bool
    {
        return $user->isAdmin() || $this->isHandledBy($user);
    }

    /**
     * Peserta percakapan dan pemilik akses bukti bayar: pelanggan pemilik + penjual terkait.
     */
    public function isParticipant(User $user): bool
    {
        return $this->user_id === $user->id || $this->isHandledBy($user);
    }

    /**
     * Boleh melihat halaman detail pesanan.
     */
    public function canBeViewedBy(User $user): bool
    {
        return $this->user_id === $user->id || $this->canBeManagedBy($user);
    }

    /**
     * Path gambar QRIS milik penjual pesanan ini (null = QRIS kantin/admin).
     */
    public function qrisPath(): ?string
    {
        return PaymentSetting::where('user_id', $this->seller_id)->value('qris_path');
    }

    public function canBeCancelledByCustomer(): bool
{
    if ($this->status !== 'pending') {
        return false;
    }

    $p = $this->payment;
    if (! $p) {
        return true;
    }

    // sudah lunas, atau QRIS yang bukti bayarnya sedang diperiksa
    return ! ($p->status === 'paid' || ($p->method === 'qris' && $p->status === 'pending'));
}
}