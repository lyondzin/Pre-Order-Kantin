<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginOtpController extends Controller
{
    private function pendingUser(): ?User
    {
        $pending = session('login.otp');

        return $pending ? User::find($pending['id']) : null;
    }

    private function mask(string $email): string
    {
        [$name, $domain] = explode('@', $email);

        return substr($name, 0, 2).str_repeat('*', max(strlen($name) - 2, 1)).'@'.$domain;
    }

    public function show()
    {
        $user = $this->pendingUser();
        if (! $user) {
            return redirect()->route('login');
        }

        return view('auth.login-otp', ['email' => $this->mask($user->email)]);
    }

    public function verify(Request $request, OtpService $otp)
    {
        $user = $this->pendingUser();
        if (! $user) {
            return redirect()->route('login');
        }

        $request->validate(['code' => 'required|digits:6']);

        if (! $otp->verify($user, $request->input('code'))) {
            return back()->withErrors(['code' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        $remember = (bool) session('login.otp.remember');
        $request->session()->forget('login.otp');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function resend(OtpService $otp)
    {
        $user = $this->pendingUser();
        if (! $user) {
            return redirect()->route('login');
        }

        try {
            $otp->send($user);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['code' => 'Gagal mengirim email, coba lagi.']);
        }

        return back()->with('status', 'Kode OTP baru sudah dikirim.');
    }

    public function cancel(Request $request)
    {
        $request->session()->forget('login.otp');

        return redirect()->route('login');
    }
}