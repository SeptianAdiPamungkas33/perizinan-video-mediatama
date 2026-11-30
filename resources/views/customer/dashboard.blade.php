<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Dashboard Customer
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome Banner --}}
            <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-2xl shadow-lg p-8 text-white mb-8">

                <p class="text-indigo-100 text-sm font-medium mb-2">
                    CUSTOMER AREA
                </p>

                <h1 class="text-3xl font-bold mb-3">
                    Selamat datang, {{ auth()->user()->name }}!
                </h1>

                <p class="text-blue-100 max-w-2xl">
                    Selamat datang di platform perizinan video.
                    Silakan jelajahi katalog video, ajukan permintaan akses,
                    dan pantau status izin menonton Anda.
                </p>

                <div class="mt-6">
                    <a href="{{ route('customer.videos.index') }}"
                        class="inline-flex items-center bg-white text-indigo-700 font-semibold px-5 py-3 rounded-xl hover:bg-indigo-50 transition">
                        Jelajahi Katalog Video
                    </a>
                </div>

            </div>

            {{-- Shortcut Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                {{-- Katalog --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">

                    <div class="flex items-start gap-4">

                        <div class="bg-indigo-100 text-indigo-600 rounded-xl p-4">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-8 h-8"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 10l4.5-3v10l-4.5-3M5 6h10v12H5z" />
                            </svg>
                        </div>

                        <div class="flex-1">

                            <h3 class="text-lg font-bold text-gray-800 mb-2">
                                Katalog Video
                            </h3>

                            <p class="text-gray-500 text-sm leading-relaxed">
                                Temukan video yang tersedia dan ajukan
                                permintaan izin untuk menontonnya.
                            </p>

                            <a href="{{ route('customer.videos.index') }}"
                                class="inline-flex mt-4 text-indigo-600 font-semibold hover:text-indigo-800">
                                Lihat katalog →
                            </a>

                        </div>

                    </div>

                </div>

                {{-- Request --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">

                    <div class="flex items-start gap-4">

                        <div class="bg-green-100 text-green-600 rounded-xl p-4">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-8 h-8"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div class="flex-1">

                            <h3 class="text-lg font-bold text-gray-800 mb-2">
                                Permintaan Izin Saya
                            </h3>

                            <p class="text-gray-500 text-sm leading-relaxed">
                                Pantau permintaan akses video, status persetujuan,
                                dan masa berlaku izin Anda.
                            </p>

                            <a href="{{ route('customer.requests.index') }}"
                                class="inline-flex mt-4 text-green-600 font-semibold hover:text-green-800">
                                Lihat permintaan →
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Panduan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-5">
                    Cara Menggunakan Platform
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold">
                            1
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-800">
                                Pilih Video
                            </h4>

                            <p class="text-sm text-gray-500 mt-1">
                                Cari video yang ingin Anda tonton melalui katalog.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold">
                            2
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-800">
                                Ajukan Izin
                            </h4>

                            <p class="text-sm text-gray-500 mt-1">
                                Kirim permintaan akses dan tunggu persetujuan admin.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold">
                            3
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-800">
                                Tonton Video
                            </h4>

                            <p class="text-sm text-gray-500 mt-1">
                                Jika izin disetujui dan masih aktif, Anda dapat menonton video.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>