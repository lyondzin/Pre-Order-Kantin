<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, OtpService $otp): RedirectResponse
    {
        $user = $request->authenticate(); // belum login

        $request->session()->regenerate();
        $request->session()->put('login.otp', [
            'id' => $user->id,
            'remember' => $request->boolean('remember'),
        ]);

        try {
            $otp->send($user);
        } catch (\Throwable $e) {
            report($e);
            $request->session()->forget('login.otp');

            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Gagal mengirim kode OTP. Periksa konfigurasi email lalu coba lagi.',
            ]);
        }

        return redirect()->route('login.otp');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}