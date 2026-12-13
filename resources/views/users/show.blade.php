
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800">
            Detail User
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl font-black">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div>
                        <h3 class="text-2xl font-black text-slate-800">
                            {{ $user->name }}
                        </h3>
                        <p class="text-slate-500">
                            Detail informasi pengguna
                        </p>
                    </div>
                </div>

                <div class="space-y-5">
                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-sm text-slate-400 font-bold mb-1">
                            ID Pengguna
                        </p>
                        <p class="text-slate-800 font-semibold">
                            {{ $user->id }}
                        </p>
                    </div>

                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-sm text-slate-400 font-bold mb-1">
                            Nama
                        </p>
                        <p class="text-slate-800 font-semibold">
                            {{ $user->name }}
                        </p>
                    </div>

                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-sm text-slate-400 font-bold mb-1">
                            Email
                        </p>
                        <p class="text-slate-800 font-semibold">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-sm text-slate-400 font-bold mb-1">
                            Role
                        </p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-bold
                            {{ $user->role === 'admin'
                                ? 'bg-indigo-100 text-indigo-700'
                                : 'bg-slate-100 text-slate-700' }}">
                            {{ ucfirst($user->role ?? 'user') }}
                        </span>
                    </div>

                    <div class="pb-4">
                        <p class="text-sm text-slate-400 font-bold mb-1">
                            Tanggal Terdaftar
                        </p>
                        <p class="text-slate-800 font-semibold">
                            {{ $user->created_at?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('users.edit', $user->id) }}"
                       class="px-6 py-3 bg-amber-500 text-white rounded-xl font-bold hover:bg-amber-600">
                        Edit User
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200">
                        Kembali
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

