<x-app-layout>
    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Dashboard
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Selamat datang di panel pengelolaan Perizinan Video.
                </p>
            </div>

            <div class="text-sm text-gray-500">
                {{ now()->format('d F Y') }}
            </div>

        </div>

    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome Banner --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-700 via-blue-700 to-blue-600 p-6 sm:p-8 shadow-lg mb-8">

                <div class="relative z-10">
                    <p class="text-blue-100 text-sm font-medium mb-2">
                        ADMINISTRATOR PANEL
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white mb-3">
                        Selamat Datang, Admin!
                    </h1>

                    <p class="text-blue-100 max-w-2xl">
                        Kelola Customer, video, dan permintaan izin akses
                        video melalui dashboard ini.
                    </p>
                </div>

                {{-- Dekorasi --}}
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-white opacity-10 rounded-full"></div>
                <div class="absolute -right-5 -bottom-20 w-64 h-64 bg-white opacity-10 rounded-full"></div>

            </div>


            {{-- Section Title --}}
            <div class="mb-5">
                <h3 class="text-xl font-bold text-gray-800">
                    Menu Pengelolaan
                </h3>

                <p class="text-gray-500 text-sm mt-1">
                    Pilih menu yang ingin Anda kelola.
                </p>
            </div>


            {{-- Menu Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">


                {{-- Customer --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 overflow-hidden">

                    <div class="p-6">

                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">

                            {{-- Icon Users --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-3-3h-2M9 20H2v-2a3 3 0 013-3h4m6-5a4 4 0 11-8 0 4 4 0 018 0zm5 0a3 3 0 11-6 0" />
                            </svg>

                        </div>

                        <h4 class="text-lg font-bold text-gray-800 mb-2">
                            Manajemen Customer
                        </h4>

                        <p class="text-sm text-gray-500 leading-relaxed min-h-[60px]">
                            Mengelola akun Customer, menambah data,
                            mengedit informasi, dan menghapus akun.
                        </p>

                        <div class="mt-5 space-y-2">

                            <a href="{{ route('admin.customers.index') }}"
                                class="flex items-center justify-center w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition">
                                Daftar Customer
                            </a>

                            <a href="{{ route('admin.customers.create') }}"
                                class="flex items-center justify-center w-full px-4 py-2.5 border border-blue-200 text-blue-700 hover:bg-blue-50 rounded-lg text-sm font-semibold transition">
                                + Tambah Customer
                            </a>

                        </div>

                    </div>
                </div>


                {{-- Video --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 overflow-hidden">

                    <div class="p-6">

                        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mb-4">

                            {{-- Icon Video --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-2 6H5a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2z" />
                            </svg>

                        </div>

                        <h4 class="text-lg font-bold text-gray-800 mb-2">
                            Manajemen Video
                        </h4>

                        <p class="text-sm text-gray-500 leading-relaxed min-h-[60px]">
                            Mengunggah video, mengedit informasi video,
                            mengatur status, dan menghapus video.
                        </p>

                        <div class="mt-5 space-y-2">

                            <a href="{{ route('admin.videos.index') }}"
                                class="flex items-center justify-center w-full px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-semibold transition">
                                Daftar Video
                            </a>

                            <a href="{{ route('admin.videos.create') }}"
                                class="flex items-center justify-center w-full px-4 py-2.5 border border-purple-200 text-purple-700 hover:bg-purple-50 rounded-lg text-sm font-semibold transition">
                                + Upload Video
                            </a>

                        </div>

                    </div>
                </div>


                {{-- Requests --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 overflow-hidden">

                    <div class="p-6">

                        <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center mb-4">

                            {{-- Icon Request --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6M5 4h14a2 2 0 012 2v14l-4-3H5a2 2 0 01-2-2V6a2 2 0 012-2z" />
                            </svg>

                        </div>

                        <h4 class="text-lg font-bold text-gray-800 mb-2">
                            Permintaan Izin Video
                        </h4>

                        <p class="text-sm text-gray-500 leading-relaxed min-h-[60px]">
                            Memeriksa permintaan Customer serta memberikan
                            persetujuan atau penolakan akses video.
                        </p>

                        <div class="mt-5 space-y-2">

                            <a href="{{ route('admin.requests.index') }}"
                                class="flex items-center justify-center w-full px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-semibold transition">
                                Kelola Permintaan
                            </a>

                            <div class="flex items-center justify-center w-full px-4 py-2.5 text-xs text-gray-400">
                                Persetujuan & pengaturan durasi akses
                            </div>

                        </div>

                    </div>
                </div>


                {{-- Profile --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 overflow-hidden">

                    <div class="p-6">

                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mb-4">

                            {{-- Icon Profile --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a8 8 0 0116 0" />
                            </svg>

                        </div>

                        <h4 class="text-lg font-bold text-gray-800 mb-2">
                            Profil Admin
                        </h4>

                        <p class="text-sm text-gray-500 leading-relaxed min-h-[60px]">
                            Mengelola informasi profil akun Admin,
                            termasuk nama, email, dan password.
                        </p>

                        <div class="mt-5 space-y-2">

                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center justify-center w-full px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-semibold transition">
                                Edit Profil
                            </a>

                            <div class="flex items-center justify-center w-full px-4 py-2.5 text-xs text-gray-400">
                                Pengaturan akun pribadi
                            </div>

                        </div>

                    </div>
                </div>


            </div>


            {{-- Footer Information --}}
            <div class="mt-8 bg-white border border-gray-200 rounded-xl p-5">

                <div class="flex items-start gap-3">

                    <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center flex-shrink-0">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>

                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-800">
                            Informasi Sistem
                        </h4>

                        <p class="text-sm text-gray-500 mt-1">
                            Pastikan data Customer, video, dan permintaan
                            akses dikelola dengan benar. Periksa status
                            permintaan sebelum memberikan izin akses.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>