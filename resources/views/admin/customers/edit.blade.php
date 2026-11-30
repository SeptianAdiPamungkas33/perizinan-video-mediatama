<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Edit Customer
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi akun customer.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="mb-6 flex items-center gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-gray-500 hover:text-indigo-600">
                    Dashboard
                </a>

                <span class="text-gray-400">/</span>

                <a href="{{ route('admin.customers.index') }}"
                    class="text-gray-500 hover:text-indigo-600">
                    Customer
                </a>

                <span class="text-gray-400">/</span>

                <span class="font-medium text-gray-800">
                    Edit
                </span>
            </div>

            {{-- Error validasi --}}
            @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="mb-2 font-semibold text-red-700">
                    Terdapat kesalahan pada input:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                {{-- Header --}}
                <div class="border-b border-gray-200 bg-gradient-to-r from-amber-50 to-orange-50 p-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500 text-white">
                            <svg class="h-6 w-6" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-1.414-7.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Perbarui Informasi
                            </h3>

                            <p class="text-sm text-gray-500">
                                Customer ID: {{ $customer->id }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('admin.customers.update', $customer->id) }}"
                    method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6 p-6">

                        {{-- Nama --}}
                        <div>
                            <label for="name"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $customer->name) }}"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            @error('name')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Email
                            </label>

                            <input type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $customer->email) }}"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            @error('email')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Password Baru
                            </label>

                            <input type="password"
                                name="password"
                                id="password"
                                placeholder="Kosongkan jika tidak ingin mengubah password"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <div class="mt-3 rounded-lg bg-blue-50 p-3">
                                <p class="text-xs leading-relaxed text-blue-700">
                                    <strong>Informasi:</strong>
                                    Password tidak wajib diisi. Jika dikosongkan,
                                    password customer yang lama akan tetap digunakan.
                                </p>
                            </div>

                            @error('password')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label for="password_confirmation"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Ulangi password baru"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end">

                        <a href="{{ route('admin.customers.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            <svg class="h-5 w-5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Update Customer
                        </button>

                    </div>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>