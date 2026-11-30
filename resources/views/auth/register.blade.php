<x-guest-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-200">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM19 8v6M22 11h-6" />
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-bold text-gray-800">
                Buat Akun Baru
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Daftarkan diri Anda untuk menggunakan layanan
            </p>

        </div>

        {{-- Form Register --}}
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <x-input-label for="name" value="Nama Lengkap" />

                <x-text-input
                    id="name"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap" />

                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- Email --}}
            <div>
                <x-input-label for="email" value="Alamat Email" />

                <x-text-input
                    id="email"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="nama@email.com" />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" value="Password" />

                <x-text-input
                    id="password"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Buat password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                <p class="mt-1 text-xs text-gray-400">
                    Gunakan password yang aman dan mudah Anda ingat.
                </p>
            </div>

            {{-- Confirm Password --}}
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password" />

                <x-text-input
                    id="password_confirmation"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Register Button --}}
            <button
                type="submit"
                class="w-full inline-flex justify-center items-center px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 shadow-md shadow-blue-200">

                Daftar Akun
            </button>

        </form>

        {{-- Login Link --}}
        <div class="border-t border-gray-100 pt-5 text-center">

            <p class="text-sm text-gray-500">
                Sudah memiliki akun?
                <a
                    href="{{ route('login') }}"
                    class="font-semibold text-blue-600 hover:text-blue-800 transition">
                    Masuk di sini
                </a>
            </p>

        </div>

        <div class="text-center">
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} Perizinan Video
            </p>
        </div>

    </div>

</x-guest-layout>