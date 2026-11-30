<x-guest-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-100 text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zM8 10V7a4 4 0 118 0v3" />
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-bold text-gray-800">
                Reset Password
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Buat password baru untuk mengamankan akun Anda.
            </p>

        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            {{-- Token --}}
            <input
                type="hidden"
                name="token"
                value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div>
                <x-input-label for="email" value="Alamat Email" />

                <x-text-input
                    id="email"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="email"
                    name="email"
                    :value="old('email', $request->email)"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com" />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" value="Password Baru" />

                <x-text-input
                    id="password"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Masukkan password baru" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Password Confirmation --}}
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />

                <x-text-input
                    id="password_confirmation"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password baru" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                class="w-full inline-flex justify-center items-center px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 shadow-md shadow-blue-200">

                Simpan Password Baru
            </button>

        </form>

        <div class="border-t border-gray-100 pt-5 text-center">

            <a
                href="{{ route('login') }}"
                class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                &larr; Kembali ke login
            </a>

        </div>

    </div>

</x-guest-layout>