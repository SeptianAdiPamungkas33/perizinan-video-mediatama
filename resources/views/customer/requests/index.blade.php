<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Permintaan Izin Saya
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Riwayat Permintaan
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Pantau status permintaan akses video Anda.
                    </p>
                </div>

                <a href="{{ route('customer.videos.index') }}"
                    class="inline-flex justify-center items-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-3 rounded-xl transition">
                    + Ajukan Izin Video
                </a>

            </div>

            {{-- Main Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="p-6 border-b border-gray-200">

                    <h3 class="text-lg font-bold text-gray-800">
                        Daftar Permintaan
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Riwayat permintaan izin video yang pernah Anda ajukan.
                    </p>

                </div>

                @if ($requests->count() > 0)

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Video
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Tanggal Permintaan
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Masa Akses
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Catatan Admin
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach ($requests as $request)

                            <tr class="hover:bg-gray-50 transition">

                                {{-- Video --}}
                                <td class="px-6 py-4">

                                    <div class="font-semibold text-gray-800">
                                        {{ $request->video->title ?? 'Video sudah dihapus' }}
                                    </div>

                                    <div class="text-xs text-gray-400 mt-1">
                                        ID Video: {{ $request->video_id ?? '-' }}
                                    </div>

                                </td>

                                {{-- Request Date --}}
                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">

                                    {{ $request->requested_at
                                                ? \Carbon\Carbon::parse($request->requested_at)->format('d-m-Y H:i')
                                                : '-' }}

                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">

                                    @if ($request->status === 'pending')

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        Menunggu
                                    </span>

                                    @elseif ($request->status === 'approved')

                                    @if ($request->access && $request->access->isValid())

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        Aktif
                                    </span>

                                    @elseif ($request->access && $request->access->revoked_at !== null)

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        Dicabut
                                    </span>

                                    @elseif ($request->access && $request->access->expires_at <= now())

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                        Expired
                                        </span>

                                        @else

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            Disetujui
                                        </span>

                                        @endif

                                        @elseif ($request->status === 'rejected')

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                            Ditolak
                                        </span>

                                        @else

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            {{ ucfirst($request->status) }}
                                        </span>

                                        @endif

                                </td>

                                {{-- Access Period --}}
                                <td class="px-6 py-4 text-sm text-gray-600">

                                    @if ($request->access)

                                    <div class="whitespace-nowrap">
                                        <span class="text-gray-400">Mulai:</span>
                                        {{ $request->access->starts_at->format('d-m-Y H:i') }}
                                    </div>

                                    <div class="whitespace-nowrap mt-1">
                                        <span class="text-gray-400">Berakhir:</span>
                                        {{ $request->access->expires_at->format('d-m-Y H:i') }}
                                    </div>

                                    @else

                                    <span class="text-gray-400">Belum tersedia</span>

                                    @endif

                                </td>

                                {{-- Admin Note --}}
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">

                                    @if ($request->admin_note)

                                    <div class="whitespace-normal break-words">
                                        {{ $request->admin_note }}
                                    </div>

                                    @else

                                    <span class="text-gray-400">-</span>

                                    @endif

                                </td>

                                {{-- Action --}}
                                <td class="px-6 py-4 whitespace-nowrap">

                                    @if ($request->access && $request->access->isValid())

                                    <a href="{{ route('customer.videos.watch', $request->video_id) }}"
                                        class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                                        ▶ Tonton
                                    </a>

                                    @elseif ($request->status === 'pending')

                                    <span class="text-sm text-yellow-600">
                                        Menunggu admin
                                    </span>

                                    @elseif ($request->status === 'rejected')

                                    <span class="text-sm text-red-500">
                                        Tidak disetujui
                                    </span>

                                    @elseif ($request->status === 'approved')

                                    {{-- Akses habis atau dicabut: bisa ajukan ulang --}}
                                    <form action="{{ route('customer.videos.request', $request->video_id) }}"
                                        method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                                            Ajukan Ulang
                                        </button>
                                    </form>

                                    @else

                                    <span class="text-sm text-gray-400">
                                        Tidak tersedia
                                    </span>

                                    @endif

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="p-6 border-t border-gray-200">
                    {{ $requests->links() }}
                </div>

                @else

                {{-- Empty State --}}
                <div class="py-16 px-6 text-center">

                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-8 h-8 text-gray-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12h6m-6 4h6M5 4h14a2 2 0 012 2v14H3V6a2 2 0 012-2z" />
                        </svg>

                    </div>

                    <h3 class="text-lg font-semibold text-gray-800">
                        Belum Ada Permintaan
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Anda belum pernah mengajukan permintaan izin video.
                    </p>

                    <a href="{{ route('customer.videos.index') }}"
                        class="inline-flex mt-5 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-semibold transition">
                        Jelajahi Video
                    </a>

                </div>

                @endif

            </div>

            {{-- Back --}}
            <div class="mt-6">
                <a href="{{ route('customer.dashboard') }}"
                    class="text-gray-600 hover:text-indigo-600 font-medium transition">
                    ← Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>

</x-app-layout>