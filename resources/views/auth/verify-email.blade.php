<x-guest-layout>
    <h2 class="text-2xl font-black text-gray-800 text-center">Verifikasi Email</h2>
    <p class="text-gray-500 text-sm text-center mt-2 mb-6">
        Masukkan 6 digit kode OTP yang dikirim ke <b>{{ auth()->user()->email }}</b>. Berlaku 10 menit.
    </p>
    @if(session('status'))
        <div class="mb-4 text-sm font-bold text-green-600">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('otp.verify') }}" class="space-y-4">
        @csrf
        <x-text-input name="code" inputmode="numeric" maxlength="6" required autofocus placeholder="••••••"
            class="block w-full text-center text-2xl tracking-[0.5em] rounded-2xl" />
        <x-input-error :messages="$errors->get('code')" />
        <x-primary-button class="w-full justify-center">Verifikasi</x-primary-button>
    </form>
    <div class="flex justify-between mt-6 text-sm">
        <form method="POST" action="{{ route('verification.send') }}">@csrf
            <button class="text-indigo-600 font-bold hover:underline">Kirim ulang kode</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="text-gray-500 hover:underline">Keluar</button>
        </form>
    </div>
</x-guest-layout>