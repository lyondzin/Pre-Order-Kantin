<?php

namespace App\Models;

use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, MustVerifyEmailTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'admin', 'seller' or 'user'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_cash_verified' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    /**
     * Menu yang dijual user ini (khusus role seller).
     */
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * Email termasuk domain Pradita.
     */
    public function isPraditaEmail(): bool
    {
        return in_array(
            Str::lower(Str::afterLast($this->email, '@')),
            ['student.pradita.ac.id', 'pradita.ac.id'],
            true
        );
    }

    /**
     * Dipanggil setelah OTP benar (atau saat admin membuat user):
     * menandai email terverifikasi dan menyimpan status hak Cash.
     */
    public function markVerified(): void
    {
        $this->forceFill([
            'email_verified_at' => $this->email_verified_at ?? now(),
            'is_cash_verified' => $this->isPraditaEmail(),
        ])->save();
    }

    /**
     * Boleh bayar Cash hanya jika email sudah terverifikasi OTP,
     * domainnya Pradita, dan flag di database aktif.
     */
    public function canPayCash(): bool
    {
        return $this->is_cash_verified
            && $this->hasVerifiedEmail()
            && $this->isPraditaEmail();
    }
}