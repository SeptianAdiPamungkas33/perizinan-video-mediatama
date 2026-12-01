<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Detail Request
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Periksa detail permintaan dan kelola persetujuan akses video.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="mb-6 flex items-center gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-gray-500 hover:text-indigo-600">
                    Dashboard
                </a>

                <span class="text-gray-400">/</span>

                <a href="{{ route('admin.requests.index') }}"
                    class="text-gray-500 hover:text-indigo-600">
                    Request
                </a>

                <span class="text-gray-400">/</span>

                <span class="font-medium text-gray-800">
                    Detail
                </span>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                <svg class="h-5 w-5 shrink-0" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>

                <p class="text-sm font-medium">
                    {{ session('success') }}
                </p>
            </div>
            @endif

            @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="mb-2 font-semibold text-red-700">
                    Terdapat kesalahan:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Header Detail --}}
            <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 bg-gradient-to-r from-indigo-600 to-blue-600 p-6 text-white sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-sm text-indigo-100">
                            Request ID #{{ $videoRequest->id }}
                        </p>

                        <h3 class="mt-1 text-xl font-bold">
                            Permintaan Akses Video
                        </h3>

                        <p class="mt-2 text-sm text-indigo-100">
                            Diajukan pada
                            {{ $videoRequest->created_at->format('d M Y, H:i') }} WIB
                        </p>
                    </div>

                    <div>
                        @if ($videoRequest->status === 'pending')
                        <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-800">
                            Menunggu Persetujuan
                        </span>
                        @elseif ($videoRequest->status === 'approved')
                        <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-bold text-green-800">
                            Disetujui
                        </span>
                        @elseif ($videoRequest->status === 'rejected')
                        <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-sm font-bold text-red-800">
                            Ditolak
                        </span>
                        @else
                        <span class="inline-flex rounded-full bg-gray-100 px-4 py-2 text-sm font-bold text-gray-800">
                            {{ ucfirst($videoRequest->status) }}
                        </span>
                        @endif
                    </div>

                </div>
            </div>

            {{-- Informasi Customer --}}
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                        <svg class="h-6 w-6" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Informasi Customer
                        </h3>

                        <p class="text-sm text-gray-500">
                            Identitas pemohon izin video.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Nama Customer
                        </p>

                        <p class="mt-2 font-semibold text-gray-800">
                            {{ $videoRequest->user->name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Email
                        </p>

                        <p class="mt-2 break-all font-semibold text-gray-800">
                            {{ $videoRequest->user->email ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi Video --}}
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                        <svg class="h-6 w-6" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 19h8a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Informasi Video
                        </h3>

                        <p class="text-sm text-gray-500">
                            Video yang ingin diakses customer.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Judul Video
                    </p>

                    <p class="mt-2 text-lg font-semibold text-gray-800">
                        {{ $videoRequest->video->title ?? '-' }}
                    </p>

                    @if ($videoRequest->video->description ?? false)
                    <div class="mt-3 border-t border-gray-200 pt-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Deskripsi
                        </p>

                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-600">
                            {{ $videoRequest->video->description }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Status Akses --}}
            @if ($videoRequest->access)
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <svg class="h-6 w-6" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Informasi Akses
                        </h3>

                        <p class="text-sm text-gray-500">
                            Detail masa izin akses video.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-xl bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Mulai Akses
                        </p>

                        <p class="mt-2 font-semibold text-gray-800">
                            {{ $videoRequest->access->starts_at
        ? \Carbon\Carbon::parse($videoRequest->access->starts_at)->format('d M Y, H:i')
        : '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Masa Berlaku Sampai
                        </p>

                        <p class="mt-2 font-semibold text-gray-800">
                            {{ $videoRequest->access->expires_at
                                    ? \Carbon\Carbon::parse($videoRequest->access->expires_at)->format('d M Y, H:i')
                                    : '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4 sm:col-span-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Status Akses
                        </p>

                        <div class="mt-2">
                            @if ($videoRequest->access->status === 'active')
                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Active
                            </span>
                            @elseif ($videoRequest->access->status === 'revoked')
                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Revoked
                            </span>
                            @elseif ($videoRequest->access->status === 'expired')
                            <span class="inline-flex rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">
                                Expired
                            </span>
                            @else
                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                {{ ucfirst($videoRequest->access->status) }}
                            </span>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Tombol Cabut Akses --}}
                @if ($videoRequest->access->status === 'active')
                <form action="{{ route('admin.accesses.revoke', $videoRequest->access->id) }}"
                    method="POST"
                    class="mt-5 border-t border-gray-200 pt-5">
                    @csrf

                    <button type="submit"
                        onclick="return confirm('Cabut akses video untuk customer ini? Customer tidak akan bisa menonton lagi.')"
                        class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-700 sm:w-auto">
                        Cabut Akses
                    </button>
                </form>
                @endif
            </div>
            @endif

            {{-- Catatan Admin --}}
            @if ($videoRequest->admin_note)
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="mb-3 font-semibold text-gray-800">
                    Catatan Admin
                </h3>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="whitespace-pre-line text-sm leading-relaxed text-gray-600">
                        {{ $videoRequest->admin_note }}
                    </p>
                </div>
            </div>
            @endif

            {{-- Form Persetujuan / Penolakan --}}
            @if ($videoRequest->status === 'pending')

            <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- APPROVE --}}
                <div class="overflow-hidden rounded-2xl border border-green-200 bg-white shadow-sm">

                    <div class="border-b border-green-200 bg-green-50 p-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                <svg class="h-6 w-6" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-semibold text-green-800">
                                    Setujui Request
                                </h3>

                                <p class="text-xs text-green-600">
                                    Berikan akses kepada customer.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.requests.approve', $videoRequest->id) }}"
                        method="POST">
                        @csrf

                        <div class="space-y-5 p-5">

                            {{-- Durasi --}}
                            <div>
                                <label for="duration_hours"
                                    class="mb-2 block text-sm font-medium text-gray-700">
                                    Durasi Akses
                                </label>

                                <select name="duration_hours"
                                    id="duration_hours"
                                    required
                                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

                                    <option value="1">1 Jam</option>
                                    <option value="6">6 Jam</option>
                                    <option value="12">12 Jam</option>
                                    <option value="24">24 Jam (1 Hari)</option>
                                    <option value="48">48 Jam (2 Hari)</option>
                                    <option value="72">72 Jam (3 Hari)</option>
                                    <option value="168">168 Jam (7 Hari)</option>
                                    <option value="720">720 Jam (30 Hari)</option>
                                </select>

                                <p class="mt-2 text-xs text-gray-500">
                                    Akses akan berakhir secara otomatis sesuai durasi.
                                </p>
                            </div>

                            {{-- Catatan --}}
                            <div>
                                <label for="approve_note"
                                    class="mb-2 block text-sm font-medium text-gray-700">
                                    Catatan Admin (Opsional)
                                </label>

                                <textarea name="admin_note"
                                    id="approve_note"
                                    rows="3"
                                    placeholder="Tambahkan catatan..."
                                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">{{ old('admin_note') }}</textarea>
                            </div>

                        </div>

                        <div class="border-t border-gray-200 bg-gray-50 p-5">
                            <button type="submit"
                                onclick="return confirm('Apakah Anda yakin ingin menyetujui permintaan ini?')"
                                class="w-full rounded-xl bg-green-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-green-700">
                                ✓ Setujui dan Berikan Akses
                            </button>
                        </div>

                    </form>
                </div>

                {{-- REJECT --}}
                <div class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">

                    <div class="border-b border-red-200 bg-red-50 p-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600">
                                <svg class="h-6 w-6" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-semibold text-red-800">
                                    Tolak Request
                                </h3>

                                <p class="text-xs text-red-600">
                                    Tolak permintaan akses customer.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.requests.reject', $videoRequest->id) }}"
                        method="POST">
                        @csrf

                        <div class="space-y-5 p-5">

                            <div>
                                <label for="reject_note"
                                    class="mb-2 block text-sm font-medium text-gray-700">
                                    Alasan Penolakan
                                </label>

                                <textarea name="admin_note"
                                    id="reject_note"
                                    rows="5"
                                    required
                                    placeholder="Tuliskan alasan penolakan..."
                                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">{{ old('admin_note') }}</textarea>

                                @error('admin_note')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <div class="rounded-lg bg-red-50 p-3">
                                <p class="text-xs leading-relaxed text-red-700">
                                    Alasan penolakan akan disimpan sebagai catatan permintaan.
                                </p>
                            </div>

                        </div>

                        <div class="border-t border-gray-200 bg-gray-50 p-5">
                            <button type="submit"
                                onclick="return confirm('Apakah Anda yakin ingin menolak permintaan ini?')"
                                class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                                ✕ Tolak Permintaan
                            </button>
                        </div>

                    </form>
                </div>

            </div>

            @else

            {{-- Request sudah diproses --}}
            <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 p-5">
                <div class="flex items-start gap-3">
                    <svg class="h-6 w-6 shrink-0 text-blue-600"
                        fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>

                    <div>
                        <h3 class="font-semibold text-blue-800">
                            Request Telah Diproses
                        </h3>

                        <p class="mt-1 text-sm text-blue-700">
                            Permintaan ini telah
                            <strong>{{ $videoRequest->status }}</strong>.
                            Form persetujuan dan penolakan sudah tidak tersedia.
                        </p>
                    </div>
                </div>
            </div>

            @endif

            {{-- Navigasi --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-between">
                <a href="{{ route('admin.requests.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                    ← Kembali ke Daftar Request
                </a>

                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-900">
                    Dashboard Admin
                </a>
            </div>

        </div>
    </div>
</x-app-layout>