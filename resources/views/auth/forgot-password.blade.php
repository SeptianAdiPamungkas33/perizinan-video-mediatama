<x-guest-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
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
                Lupa Password?
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Jangan khawatir, kami akan membantu Anda memulihkan akun.
            </p>

        </div>

        {{-- Description --}}
        <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
            <p class="text-sm text-blue-700 leading-relaxed">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan
                link untuk membuat password baru.
            </p>
        </div>

        {{-- Session Status --}}
        <x-auth-session-status
            class="mb-4"
            :status="session('status')" />

        {{-- Form --}}
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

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
                    placeholder="nama@email.com" />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <button
                type="submit"
                class="w-full inline-flex justify-center items-center px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 shadow-md shadow-blue-200">

                Kirim Link Reset Password
            </button>

        </form>

        {{-- Back to Login --}}
        <div class="border-t border-gray-100 pt-5 text-center">

            <a
                href="{{ route('login') }}"
                class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                &larr; Kembali ke halaman login
            </a>

        </div>

    </div>

</x-guest-layout>