
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800">
            Edit User
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">

                <h3 class="text-xl font-black text-slate-800 mb-6">
                    Edit Data Pengguna
                </h3>

                @if ($errors->any())
                    <div class="mb-5 p-4 bg-red-100 text-red-700 rounded-xl">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.update', $user->id) }}"
                      method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-bold text-slate-700 mb-2">
                            Nama
                        </label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="email" class="block font-bold text-slate-700 mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="role" class="block font-bold text-slate-700 mb-2">
                            Role
                        </label>
                        <select id="role" name="role" required
                                class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                                User
                            </option>
                            <option value="seller" {{ old('role', $user->role) === 'seller' ? 'selected' : '' }}>Penjual</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="password" class="block font-bold text-slate-700 mb-2">
                            Password Baru
                        </label>
                        <input type="password" id="password" name="password"
                               minlength="8" autocomplete="new-password"
                               placeholder="Kosongkan jika tidak ingin mengubah password"
                               class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                                class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('users.index') }}"
                           class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
