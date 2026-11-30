<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Upload Video
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Tambahkan video baru ke dalam sistem.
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
                    Upload
                </span>
            </div>

            {{-- Error --}}
            @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="mb-2 font-semibold text-red-700">
                    Upload gagal. Periksa kembali data berikut:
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
                <div class="border-b border-gray-200 bg-gradient-to-r from-indigo-50 to-blue-50 p-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-white">
                            <svg class="h-6 w-6" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 16V4m0 0L8 8m4-4l4 4M4 16v4h16v-4" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Informasi Video
                            </h3>

                            <p class="text-sm text-gray-500">
                                Lengkapi informasi dan pilih file video.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('admin.videos.store') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf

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
                                value="{{ old('title') }}"
                                required
                                placeholder="Contoh: Tutorial Penggunaan Aplikasi"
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
                                placeholder="Jelaskan isi video..."
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>

                            @error('description')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Upload File --}}
                        <div>
                            <label for="video"
                                class="mb-2 block text-sm font-medium text-gray-700">
                                File Video
                            </label>

                            <div class="rounded-2xl border-2 border-dashed border-indigo-200 bg-indigo-50/50 p-6 transition hover:border-indigo-400 hover:bg-indigo-50">

                                <div class="text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                        <svg class="h-8 w-8" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                    </div>

                                    <p class="mt-4 text-sm font-semibold text-gray-700">
                                        Pilih file video dari perangkat
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Format MP4, MKV, WEBM, MOV, atau AVI
                                    </p>

                                    <input type="file"
                                        name="video"
                                        id="video"
                                        accept=".mp4,.mkv,.webm,.mov,.avi,video/*"
                                        required
                                        class="mt-5 block w-full cursor-pointer text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-700">

                                    <p class="mt-3 text-xs text-gray-500">
                                        Maksimal ukuran file: 100 MB
                                    </p>
                                </div>

                            </div>

                            @error('video')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Informasi --}}
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 shrink-0 text-blue-600"
                                    fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>

                                <div>
                                    <p class="text-sm font-semibold text-blue-800">
                                        Informasi Upload
                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-blue-700">
                                        Video yang berhasil diupload akan tersimpan
                                        pada penyimpanan sistem. Pastikan judul,
                                        deskripsi, dan file video sesuai sebelum
                                        melakukan upload.
                                    </p>
                                </div>
                            </div>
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
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Upload Video
                        </button>

                    </div>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>