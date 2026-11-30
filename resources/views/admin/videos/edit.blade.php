<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Edit Video
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi dan pengaturan video.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="mb-6 flex items-center gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-gray-500 hover:text-indigo-600">
                    Dashboard
                </a>

                <span class="text-gray-400">/</span>

                <a href="{{ route('admin.videos.index') }}"
                    class="text-gray-500 hover:text-indigo-600">
                    Video
                </a>

                <span class="text-gray-400">/</span>

                <span class="font-medium text-gray-800">
                    Edit
                </span>
            </div>

            {{-- Error --}}
            @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="mb-2 font-semibold text-red-700">
                    Terdapat kesalahan pada input:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                {{-- Header --}}
                <div class="border-b border-gray-200 bg-gradient-to-r from-amber-50 to-orange-50 p-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500 text-white">
                            <svg class="h-6 w-6" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-1.414-7.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Edit Informasi Video
                            </h3>

                            <p class="text-sm text-gray-500">
                                Video ID: {{ $video->id }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('admin.videos.update', $video->id) }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6 p-6">

                        {{-- Judul --}}
                        <div>
                            <label for="title"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Judul Video
                            </label>

                            <input type="text"
                                name="title"
                                id="title"
                                value="{{ old('title', $video->title) }}"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            @error('title')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label for="description"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Deskripsi Video
                            </label>

                            <textarea name="description"
                                id="description"
                                rows="4"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description', $video->description) }}</textarea>

                            @error('description')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- File Lama --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                File Video Saat Ini
                            </label>

                            <div class="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                    <svg class="h-6 w-6" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 19h8a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="break-all text-sm font-medium text-gray-800">
                                        {{ $video->original_filename }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Ukuran:
                                        {{ number_format($video->file_size / 1048576, 2) }}
                                        MB
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- File Pengganti --}}
                        <div>
                            <label for="video"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Ganti File Video (Opsional)
                            </label>

                            <div class="rounded-2xl border-2 border-dashed border-amber-200 bg-amber-50/50 p-5">

                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                        <svg class="h-6 w-6" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 12V4m0 0L8 8m4-4l4 4" />
                                        </svg>
                                    </div>

                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-700">
                                            Upload file pengganti
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Kosongkan jika tidak ingin mengganti file.
                                        </p>
                                    </div>
                                </div>

                                <input type="file"
                                    name="video"
                                    id="video"
                                    accept=".mp4,.mkv,.webm,.mov,.avi,video/*"
                                    class="mt-4 block w-full cursor-pointer text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-amber-600">

                                <p class="mt-2 text-xs text-gray-500">
                                    Format MP4, MKV, WEBM, MOV, AVI.
                                    Maksimal 100 MB.
                                </p>
                            </div>

                            @error('video')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div>
                            <label for="is_active"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                Status Video
                            </label>

                            <select name="is_active"
                                id="is_active"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                                <option value="1"
                                    {{ old('is_active', $video->is_active) == 1 ? 'selected' : '' }}>
                                    Aktif — Video tersedia untuk customer
                                </option>

                                <option value="0"
                                    {{ old('is_active', $video->is_active) == 0 ? 'selected' : '' }}>
                                    Nonaktif — Video tidak tersedia
                                </option>
                            </select>

                            <p class="mt-2 text-xs text-gray-500">
                                Video nonaktif tidak akan tersedia untuk customer
                                melakukan permintaan akses baru.
                            </p>

                            @error('is_active')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Informasi --}}
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <p class="text-sm leading-relaxed text-blue-700">
                                <strong>Perhatian:</strong>
                                Jika mengganti file video, file sebelumnya akan
                                digantikan oleh file baru sesuai proses penyimpanan
                                pada sistem.
                            </p>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end">

                        <a href="{{ route('admin.videos.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            <svg class="h-5 w-5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Update Video
                        </button>

                    </div>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>