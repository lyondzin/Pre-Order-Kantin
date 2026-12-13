<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Akun</p>
        <h2 class="text-2xl font-extrabold text-slate-900">Pengaturan Profil</h2>
    </x-slot>

    @php
        $u = auth()->user();
        $roleLabel = ['admin' => 'Admin', 'seller' => 'Penjual'][$u->role] ?? 'Pelanggan';
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Kartu identitas --}}
            <div class="relative overflow-hidden bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-indigo-50"></div>
                <span class="relative w-20 h-20 rounded-3xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white grid place-items-center text-3xl font-black shadow-lg shadow-indigo-200">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </span>
                <div class="relative flex-1">
                    <h3 class="text-2xl font-extrabold text-slate-900">{{ $u->name }}</h3>
                    <p class="text-sm text-slate-500">{{ $u->email }}</p>
                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-bold">
                        <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700">{{ $roleLabel }}</span>
                        @if($u->hasVerifiedEmail())
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">✓ Email terverifikasi</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700">⚠ Email belum terverifikasi</span>
                        @endif
                        @if(! $u->isAdmin() && ! $u->isSeller())
                            <span class="px-3 py-1 rounded-full {{ $u->canPayCash() ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $u->canPayCash() ? '💵 Bisa bayar Cash' : '📲 Pembayaran QRIS' }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
                        <div class="max-w-xl">@include('profile.partials.update-profile-information-form')</div>
                    </div>
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
                        <div class="max-w-xl">@include('profile.partials.update-password-form')</div>
                    </div>
                </div>

                <div>
                    <div class="bg-rose-50/60 rounded-3xl border border-rose-100 p-6 sm:p-8">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>