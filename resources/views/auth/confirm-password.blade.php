<x-guest-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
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
                Konfirmasi Keamanan
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Verifikasi password Anda untuk melanjutkan.
            </p>

        </div>

        <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="password" value="Password" />

                <x-text-input
                    id="password"
                    class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    autofocus
                    placeholder="Masukkan password Anda" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <button
                type="submit"
                class="w-full inline-flex justify-center items-center px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 shadow-md shadow-blue-200">

                Konfirmasi Password
            </button>

        </form>

    </div>

</x-guest-layout>