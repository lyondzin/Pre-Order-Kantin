<x-guest-layout>
    <div class="text-center">
        <span class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 grid place-items-center text-2xl">🔑</span>
        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Lupa Kata Sandi?</h2>
        <p class="mt-2 text-sm text-slate-500">
            Masukkan email akunmu. Kami akan mengirim tautan untuk membuat kata sandi baru.
        </p>
    </div>

    <x-auth-session-status class="mt-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-semibold" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Kirim Tautan Reset</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:underline">← Kembali ke login</a>
    </p>
</x-guest-layout>