<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perizinan Video') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 bg-gray-50">

        {{-- Background Decoration --}}
        <div class="fixed top-0 left-0 w-full h-2 bg-blue-600"></div>

        {{-- Brand --}}
        <a href="/"
            class="mb-6 flex items-center gap-3">

            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-200">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-7 h-7"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 10l4.5-3v10l-4.5-3M4 6h11v12H4z" />

                </svg>

            </div>

            <div>
                <span class="block text-lg font-bold text-gray-800">
                    Perizinan Video
                </span>

                <span class="block text-xs text-gray-500">
                    Video Management System
                </span>
            </div>

        </a>


        {{-- Auth Card --}}
        <div class="w-full sm:max-w-md px-6 py-8 sm:px-8 bg-white border border-gray-100 shadow-xl shadow-gray-200/60 rounded-2xl">

            {{ $slot }}

        </div>


        {{-- Footer --}}
        <div class="mt-6 text-center">

            <p class="text-xs text-gray-400">
                Sistem Pengelolaan & Perizinan Video
            </p>

        </div>

    </div>

</body>

</html>