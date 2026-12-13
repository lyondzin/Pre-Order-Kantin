<?php

namespace App\Services;

use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    const TTL_MINUTES = 10;
    const MAX_ATTEMPTS = 5;

    public function send(User $user): void
    {
        EmailOtp::where('user_id', $user->id)->whereNull('used_at')->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        EmailOtp::create([
            'user_id' => $user->id,
            'code' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);

        Mail::raw(
            "Kode OTP Anda: {$code}\nBerlaku ".self::TTL_MINUTES." menit. Jangan bagikan kode ini ke siapa pun.",
            fn ($m) => $m->to($user->email)->subject('Kode Verifikasi Akun Kantin')
        );
    }

    public function verify(User $user, string $code): bool
    {
        $otp = EmailOtp::where('user_id', $user->id)->whereNull('used_at')->latest('id')->first();

        if (! $otp || $otp->expires_at->isPast() || $otp->attempts >= self::MAX_ATTEMPTS) {
            return false;
        }
        if (! Hash::check($code, $otp->code)) {
            $otp->increment('attempts');
            return false;
        }

        $otp->update(['used_at' => now()]); // sekali pakai
        $user->markVerified();              // set email_verified_at + status cash

        return true;
    }
}