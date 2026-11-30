<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Pengaturan Profil
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Profile Header --}}
            <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-2xl shadow-lg p-8 text-white mb-8">

                <div class="flex items-center gap-5">

                    <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold border border-white/30">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div>

                        <p class="text-blue-100 text-sm">
                            Pengaturan Akun
                        </p>

                        <h1 class="text-2xl font-bold mt-1">
                            {{ auth()->user()->name }}
                        </h1>

                        <p class="text-blue-100 mt-1">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                </div>

            </div>

            {{-- Profile Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8 mb-6">

                <div class="mb-6 pb-5 border-b border-gray-200">

                    <h3 class="text-lg font-bold text-gray-800">
                        Informasi Profil
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Perbarui nama dan alamat email akun Anda.
                    </p>

                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>

            </div>

            {{-- Password --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8 mb-6">

                <div class="mb-6 pb-5 border-b border-gray-200">

                    <h3 class="text-lg font-bold text-gray-800">
                        Keamanan Akun
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Ubah password untuk menjaga keamanan akun Anda.
                    </p>

                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>

            </div>

            {{-- Delete Account --}}
            <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-6 sm:p-8 mb-6">

                <div class="mb-6 pb-5 border-b border-red-100">

                    <h3 class="text-lg font-bold text-red-700">
                        Hapus Akun
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Bagian ini digunakan untuk menghapus akun secara permanen.
                    </p>

                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>

            {{-- Back --}}
            <div class="mt-6">

                <a href="{{ route('admin.dashboard') }}"
                    class="text-gray-600 hover:text-indigo-600 font-medium transition">
                    ← Kembali ke Dashboard
                </a>

            </div>

        </div>

    </div>

</x-app-layout>