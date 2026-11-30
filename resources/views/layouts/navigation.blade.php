<nav x-data="{ mobileOpen: false, profileOpen: false }"
    class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">

    {{-- Main Navbar --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between h-16">

            {{-- Logo & Brand --}}
            <div class="flex items-center shrink-0">

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 group">

                    {{-- Logo --}}
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-600 text-white shadow-md shadow-blue-200 group-hover:bg-blue-700 transition">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 10l4.5-3v10l-4.5-3M4 6h11v12H4z" />

                        </svg>

                    </div>

                    {{-- Brand Name --}}
                    <div class="hidden sm:block leading-tight">

                        <span class="block text-base font-bold text-gray-800">
                            Perizinan Video
                        </span>

                        <span class="block text-xs text-gray-500">
                            Video Management System
                        </span>

                    </div>

                </a>

            </div>


            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-1">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('dashboard', 'admin.dashboard', 'customer.dashboard')
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 10.5L12 3l9 7.5M5 9v12h14V9M9 21v-6h6v6" />

                    </svg>

                    Dashboard
                </a>


                {{-- Admin Menu --}}
                @if (Auth::user()->isAdmin())

                {{-- Video --}}
                <a href="{{ route('admin.videos.index') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('admin.videos.*')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10 9l5 3-5 3V9z" />

                    </svg>

                    Video
                </a>


                {{-- Customer --}}
                <a href="{{ route('admin.customers.index') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('admin.customers.*')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM20 8v6M23 11h-6" />

                    </svg>

                    Customer
                </a>


                {{-- Requests --}}
                <a href="{{ route('admin.requests.index') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('admin.requests.*')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 7h8M8 11h8M8 15h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />

                    </svg>

                    Permintaan
                </a>

                @else

                {{-- Customer Video Catalog --}}
                <a href="{{ route('customer.videos.index') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('customer.videos.*')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10 9l5 3-5 3V9z" />

                    </svg>

                    Katalog Video
                </a>


                {{-- Customer Requests --}}
                <a href="{{ route('customer.requests.index') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('customer.requests.*')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 7h8M8 11h8M8 15h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />

                    </svg>

                    Permintaan Saya
                </a>

                @endif

            </div>


            {{-- User Profile Dropdown --}}
            <div class="hidden md:flex items-center">

                <div class="relative">

                    <button
                        type="button"
                        @click="profileOpen = !profileOpen"
                        @click.outside="profileOpen = false"
                        class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-gray-50 transition focus:outline-none focus:ring-2 focus:ring-blue-500">

                        {{-- Avatar --}}
                        <div class="flex items-center justify-center w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-sm">

                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                        </div>

                        {{-- User Name --}}
                        <div class="text-left">

                            <span class="block text-sm font-semibold text-gray-700">
                                {{ Auth::user()->name }}
                            </span>

                            <span class="block text-xs text-gray-500">
                                {{ Auth::user()->isAdmin() ? 'Administrator' : 'Customer' }}
                            </span>

                        </div>

                        {{-- Dropdown Arrow --}}
                        <svg class="w-4 h-4 text-gray-400 transition"
                            :class="{ 'rotate-180': profileOpen }"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 9l-7 7-7-7" />

                        </svg>

                    </button>


                    {{-- Dropdown Menu --}}
                    <div
                        x-show="profileOpen"
                        x-transition
                        x-cloak
                        class="absolute right-0 mt-2 w-60 rounded-xl bg-white border border-gray-200 shadow-lg overflow-hidden">

                        {{-- User Information --}}
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">

                            <p class="text-sm font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1 break-all">
                                {{ Auth::user()->email }}
                            </p>

                        </div>


                        {{-- Profile --}}
                        <div class="p-2">

                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-gray-100 transition">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 text-gray-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />

                                </svg>

                                Pengaturan Profil

                            </a>


                            {{-- Logout --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button
                                    type="submit"
                                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 transition">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15 12H3m0 0l4-4m-4 4l4 4M21 5v14" />

                                    </svg>

                                    Keluar

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Mobile Hamburger --}}
            <div class="md:hidden">

                <button
                    @click="mobileOpen = !mobileOpen"
                    class="inline-flex items-center justify-center p-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <svg x-show="!mobileOpen"
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16" />

                    </svg>

                    <svg x-show="mobileOpen"
                        x-cloak
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    {{-- Mobile Navigation --}}
    <div x-show="mobileOpen"
        x-transition
        x-cloak
        class="md:hidden border-t border-gray-200 bg-white">

        <div class="px-4 py-3 space-y-1">

            {{-- Mobile Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium
               {{ request()->routeIs('dashboard', 'admin.dashboard', 'customer.dashboard')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-gray-600 hover:bg-gray-100' }}">

                Dashboard

            </a>


            {{-- Admin Mobile --}}
            @if (Auth::user()->isAdmin())

            <a href="{{ route('admin.videos.index') }}"
                class="block px-3 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('admin.videos.*')
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                Manajemen Video

            </a>

            <a href="{{ route('admin.customers.index') }}"
                class="block px-3 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('admin.customers.*')
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                Manajemen Customer

            </a>

            <a href="{{ route('admin.requests.index') }}"
                class="block px-3 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('admin.requests.*')
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                Permintaan Izin

            </a>

            @else

            <a href="{{ route('customer.videos.index') }}"
                class="block px-3 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('customer.videos.*')
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                Katalog Video

            </a>

            <a href="{{ route('customer.requests.index') }}"
                class="block px-3 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('customer.requests.*')
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                Permintaan Saya

            </a>

            @endif

        </div>


        {{-- Mobile User Information --}}
        <div class="border-t border-gray-200 px-4 py-4">

            <div class="flex items-center gap-3 mb-4">

                <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold">

                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                </div>

                <div class="min-w-0">

                    <p class="text-sm font-semibold text-gray-800 truncate">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-gray-500 truncate">
                        {{ Auth::user()->email }}
                    </p>

                    <p class="text-xs text-blue-600 mt-1">
                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'Customer' }}
                    </p>

                </div>

            </div>


            {{-- Profile --}}
            <a href="{{ route('profile.edit') }}"
                class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">

                Pengaturan Profil

            </a>


            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf

                <button type="submit"
                    class="w-full text-left px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 transition">

                    Keluar dari Akun

                </button>

            </form>

        </div>

    </div>

</nav>