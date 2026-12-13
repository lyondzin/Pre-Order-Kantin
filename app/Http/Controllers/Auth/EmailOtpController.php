<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use Illuminate\Http\Request;

class EmailOtpController extends Controller
{
    public function show(Request $request)
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('dashboard')
            : view('auth.verify-email');
    }

    public function verify(Request $request, OtpService $otp)
    {
        $request->validate(['code' => 'required|digits:6']);

        if (! $otp->verify($request->user(), $request->code)) {
            return back()->withErrors(['code' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }
        return redirect()->route('dashboard')->with('success', 'Email berhasil diverifikasi.');
    }

    public function resend(Request $request, OtpService $otp)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        try {
            $otp->send($request->user());
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['code' => 'Gagal mengirim email, coba lagi.']);
        }
        return back()->with('status', 'Kode OTP baru sudah dikirim.');
    }
}