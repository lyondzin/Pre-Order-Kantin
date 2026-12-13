<x-guest-layout>
    <div class="text-center">
        <span class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 grid place-items-center text-2xl">🔐</span>
        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Verifikasi Login</h2>
        <p class="mt-2 text-sm text-slate-500">
            Kami mengirim kode 6 digit ke <b class="text-slate-700">{{ $email }}</b>. Berlaku 10 menit.
        </p>
    </div>

    @if(session('status'))
        <div class="mt-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-semibold">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.otp.verify') }}" class="mt-6 space-y-4">
        @csrf
        <x-text-input name="code" inputmode="numeric" maxlength="6" required autofocus autocomplete="one-time-code"
                      placeholder="••••••" class="block w-full text-center text-2xl tracking-[0.5em] py-3" />
        <x-input-error :messages="$errors->get('code')" />
        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>

    <div class="mt-6 flex items-center justify-between text-sm">
        <form method="POST" action="{{ route('login.otp.resend') }}">
            @csrf
            <button class="font-bold text-indigo-600 hover:underline">Kirim ulang kode</button>
        </form>
        <form method="POST" action="{{ route('login.otp.cancel') }}">
            @csrf
            <button class="text-slate-500 hover:underline">← Kembali ke login</button>
        </form>
    </div>
</x-guest-layout>