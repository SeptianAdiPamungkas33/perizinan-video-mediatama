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
                        d="M15 10l4.5-3v10l-4.5-3M4 6h11v12H4z" />
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-bold tracking-tight text-gray-800">
                Perizinan Video
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Silakan masuk ke akun Anda untuk melanjutkan
            </p>
        </div>

        {{-- Session Status --}}
        <x-auth-session-status
            class="mb-4"
            :status="session('status')" />

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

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
                    autofocus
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
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center justify-between">

                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">

                    <span class="ms-2 text-sm text-gray-600">
                        Ingat saya
                    </span>
                </label>

                @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                    Lupa password?
                </a>
                @endif

            </div>

            {{-- Button Login --}}
            <button
                type="submit"
                class="w-full inline-flex justify-center items-center px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md shadow-blue-200">

                Masuk ke Akun
            </button>

        </form>

        {{-- Register --}}
        <div class="border-t border-gray-100 pt-5 text-center">

            <p class="text-sm text-gray-500">
                Belum memiliki akun?
                <a
                    href="{{ route('register') }}"
                    class="font-semibold text-blue-600 hover:text-blue-800 transition">
                    Daftar sekarang
                </a>
            </p>

        </div>

        {{-- Footer --}}
        <div class="text-center">
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} Perizinan Video
            </p>
        </div>

    </div>

</x-guest-layout>