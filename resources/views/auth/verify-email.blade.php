<x-guest-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-bold text-gray-800">
                Verifikasi Email
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Satu langkah lagi untuk menyelesaikan pendaftaran.
            </p>

        </div>

        {{-- Description --}}
        <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">

            <p class="text-sm text-blue-700 leading-relaxed">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </p>

        </div>

        {{-- Success Status --}}
        @if (session('status') == 'verification-link-sent')

        <div class="rounded-xl bg-green-50 border border-green-200 p-4">

            <p class="text-sm font-medium text-green-700">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </p>

        </div>

        @endif

        {{-- Action Buttons --}}
        <div class="space-y-4">

            {{-- Resend Verification --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 shadow-md shadow-blue-200">

                    Kirim Ulang Email Verifikasi
                </button>

            </form>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center px-4 py-3 bg-white border border-gray-300 rounded-xl font-semibold text-sm text-gray-600 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition duration-150">

                    Keluar dari Akun
                </button>

            </form>

        </div>

        <div class="text-center">
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} Perizinan Video
            </p>
        </div>

    </div>

</x-guest-layout>