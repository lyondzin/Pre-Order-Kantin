<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">Pengaturan QRIS</h2></x-slot>
    <div class="py-10">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
                @if(session('success'))
                    <div class="p-3 bg-green-50 text-green-700 rounded-xl text-sm font-bold">{{ session('success') }}</div>
                @endif
                @if($setting?->qris_path)
                    <img src="{{ asset('storage/'.$setting->qris_path) }}" class="w-64 rounded-xl border" alt="QRIS">
                @else
                    <p class="text-sm text-gray-500">Belum ada QRIS.</p>
                @endif
                <form method="POST" action="{{ route('settings.qris.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="file" name="qris" accept=".jpg,.jpeg,.png" required class="text-sm">
                    <x-input-error :messages="$errors->get('qris')" />
                    <button class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl">
                        {{ $setting?->qris_path ? 'Ganti' : 'Unggah' }} QRIS
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>