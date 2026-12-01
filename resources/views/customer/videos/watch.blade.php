<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Pemutar Video
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Video Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">

                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                    <div class="flex-1">

                        <div class="inline-flex items-center bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold mb-3">
                            ● AKSES AKTIF
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-3">
                            {{ $video->title }}
                        </h1>

                        <p class="text-gray-500 leading-relaxed">
                            {{ $video->description ?? 'Tidak ada deskripsi untuk video ini.' }}
                        </p>

                    </div>

                </div>

            </div>

            {{-- Access Information --}}
            <div class="bg-green-50 border border-green-200 rounded-2xl p-5 mb-6">

                <div class="flex items-start gap-3">

                    <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-700 font-bold">
                        ✓
                    </div>

                    <div class="flex-1">

                        <h3 class="font-bold text-green-800">
                            Izin Menonton Anda Aktif
                        </h3>

                        <p class="text-sm text-green-700 mt-1">
                            Anda dapat menonton video ini selama masa izin masih berlaku.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">

                            <div class="bg-white border border-green-100 rounded-xl p-4">

                                <p class="text-xs text-gray-500 mb-1">
                                    Waktu Mulai
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $access->starts_at->format('d M Y, H:i') }}
                                </p>

                            </div>

                            <div class="bg-white border border-green-100 rounded-xl p-4">

                                <p class="text-xs text-gray-500 mb-1">
                                    Masa Berlaku Sampai
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $access->expires_at->format('d M Y, H:i') }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Video Player --}}
            <div class="bg-gray-900 rounded-2xl shadow-lg overflow-hidden mb-6">

                <div class="px-5 py-4 bg-gray-800 border-b border-gray-700">

                    <h3 class="text-white font-semibold">
                        Video Player
                    </h3>

                    <p class="text-gray-400 text-sm mt-1">
                        Gunakan kontrol pemutar untuk memutar, menjeda, dan mengatur volume.
                    </p>

                </div>

                <div class="bg-black p-2 sm:p-4">

                    <video
                        controls
                        playsinline
                        preload="metadata"
                        class="w-full rounded-lg"
                        style="max-height: 75vh; min-height: 250px; background-color: black;">

                        <source src="{{ route('customer.videos.stream', $video->id) }}"
                            type="{{ $video->mime_type ?? 'video/mp4' }}">

                        Browser Anda tidak mendukung pemutar video HTML5.

                    </video>

                </div>

            </div>

            {{-- Navigation --}}
            <div class="flex flex-col sm:flex-row gap-3">

                <a href="{{ route('customer.requests.index') }}"
                    class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-3 rounded-xl transition">
                    Lihat Permintaan Izin
                </a>

                <a href="{{ route('customer.videos.index') }}"
                    class="inline-flex items-center justify-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold px-5 py-3 rounded-xl transition">
                    ← Kembali ke Katalog
                </a>

                <a href="{{ route('customer.dashboard') }}"
                    class="inline-flex items-center justify-center text-gray-600 hover:text-indigo-600 font-medium px-4 py-3 transition">
                    Dashboard
                </a>

            </div>

        </div>
    </div>

</x-app-layout>