<x-guest-layout>
    <div class="text-center">
        <span class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 grid place-items-center text-2xl">🛡️</span>
        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Buat Kata Sandi Baru</h2>
        <p class="mt-2 text-sm text-slate-500">Gunakan kata sandi yang kuat dan belum pernah kamu pakai.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi Baru" />
            <x-text-input id="password" class="block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input id="password_confirmation" class="block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Simpan Kata Sandi</x-primary-button>
    </form>
</x-guest-layout>