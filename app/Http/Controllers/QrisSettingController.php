<?php

namespace App\Http\Controllers;

use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QrisSettingController extends Controller
{
    // penjual: QRIS miliknya | admin: QRIS "kantin" (untuk menu tanpa penjual)
    private function ownerId(): ?int
    {
        $u = auth()->user();
        abort_unless($u->isAdmin() || $u->isSeller(), 403);
        return $u->isAdmin() ? null : $u->id;
    }

    public function edit()
    {
        $setting = PaymentSetting::where('user_id', $this->ownerId())->first();
        return view('settings.qris', compact('setting'));
    }

    public function update(Request $request)
    {
        $owner = $this->ownerId();
        $request->validate(['qris' => 'required|image|mimes:jpg,jpeg,png|max:2048']);

        $setting = PaymentSetting::firstOrNew(['user_id' => $owner]);
        if ($setting->qris_path) {
            Storage::disk('public')->delete($setting->qris_path);
        }
        $setting->qris_path = $request->file('qris')->store('qris', 'public');
        $setting->save();

        return back()->with('success', 'QRIS berhasil disimpan.');
    }
}