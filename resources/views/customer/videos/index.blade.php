<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Katalog Video
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Jelajahi video dan ajukan permintaan izin untuk menonton.
            </p>
        </div>

    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">

                <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-2xl p-8 text-white shadow-lg">

                    <p class="text-blue-100 text-sm font-medium mb-2">
                        VIDEO LIBRARY
                    </p>

                    <h1 class="text-3xl font-bold mb-3">
                        Jelajahi Katalog Video
                    </h1>

                    <p class="text-blue-100 max-w-2xl">
                        Pilih video yang ingin Anda tonton.
                        Ajukan permintaan akses dan tunggu persetujuan
                        administrator sebelum menonton.
                    </p>

                </div>

            </div>

            {{-- Alert Success --}}
            @if (session('success'))

            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 flex items-start gap-3">

                <div class="font-bold text-green-600">
                    ✓
                </div>

                <div>
                    {{ session('success') }}
                </div>

            </div>

            @endif

            {{-- Alert Error --}}
            @if (session('error'))

            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 flex items-start gap-3">

                <div class="font-bold text-red-600">
                    !
                </div>

                <div>
                    {{ session('error') }}
                </div>

            </div>

            @endif

            {{-- Video List --}}
            <div class="mb-6 flex items-center justify-between">

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Daftar Video
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Video yang tersedia untuk diajukan aksesnya.
                    </p>
                </div>

            </div>

            @if ($videos->count() > 0)

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                @foreach ($videos as $video)

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition duration-200 overflow-hidden flex flex-col">

                    {{-- Card Header / Icon --}}
                    <div class="bg-gradient-to-br from-indigo-50 to-blue-100 p-8 flex justify-center">

                        <div class="w-20 h-20 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-600">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-12 h-12"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M15 10l4.5-3v10l-4.5-3M5 6h10v12H5z" />
                            </svg>

                        </div>

                    </div>

                    {{-- Card Body --}}
                    <div class="p-6 flex flex-col flex-1">

                        <h3 class="text-lg font-bold text-gray-800 mb-3 break-words">
                            {{ $video->title }}
                        </h3>

                        <p class="text-gray-500 text-sm leading-relaxed mb-5">
                            {{ $video->description ?? 'Tidak ada deskripsi untuk video ini.' }}
                        </p>

                        {{-- File Information --}}
                        <div class="bg-gray-50 border border-gray-100 rounded-xl p-3 mb-5">

                            <div class="text-xs text-gray-400 mb-1">
                                Nama File
                            </div>

                            <div class="text-sm text-gray-600 break-all">
                                {{ $video->original_filename ?? 'File video' }}
                            </div>

                        </div>

                        {{-- Action --}}
                        <div class="mt-auto space-y-3">

                            @if (isset($activeAccesses[$video->id]))

                            {{-- Akses aktif: tampilkan tombol tonton --}}
                            <p class="text-xs text-green-700 bg-green-50 border border-green-100 rounded-lg px-3 py-2">
                                Akses aktif sampai
                                {{ $activeAccesses[$video->id]->expires_at->format('d-m-Y H:i') }}
                            </p>

                            <a href="{{ route('customer.videos.watch', $video->id) }}"
                                class="w-full inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-3 rounded-xl transition">
                                ▶ Tonton Video
                            </a>

                            @elseif (in_array($video->id, $pendingVideoIds))

                            {{-- Menunggu persetujuan admin --}}
                            <button type="button" disabled
                                class="w-full inline-flex items-center justify-center bg-yellow-100 text-yellow-800 font-semibold px-4 py-3 rounded-xl cursor-not-allowed">
                                Menunggu Persetujuan Admin
                            </button>

                            @else

                            {{-- Belum punya akses: ajukan izin --}}
                            <form action="{{ route('customer.videos.request', $video->id) }}"
                                method="POST">
                                @csrf

                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-3 rounded-xl transition">
                                    Ajukan Izin Menonton
                                </button>

                            </form>

                            @endif

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $videos->links() }}
            </div>

            @else

            {{-- Empty State --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-16 px-6 text-center">

                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-10 h-10 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 10l4.5-3v10l-4.5-3M5 6h10v12H5z" />
                    </svg>

                </div>

                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    Belum Ada Video
                </h3>

                <p class="text-gray-500">
                    Saat ini belum ada video yang tersedia di katalog.
                </p>

            </div>

            @endif

            {{-- Navigation --}}
            <div class="mt-8 flex flex-wrap gap-4">

                <a href="{{ route('customer.requests.index') }}"
                    class="inline-flex items-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium px-5 py-3 rounded-xl transition">
                    Riwayat Permintaan
                </a>

                <a href="{{ route('customer.dashboard') }}"
                    class="inline-flex items-center text-gray-600 hover:text-indigo-600 font-medium px-2 py-3 transition">
                    ← Dashboard
                </a>

            </div>

        </div>
    </div>

</x-app-layout>