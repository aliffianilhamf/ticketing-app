{{-- filepath: /resources/views/components/navbar.blade.php --}}
<nav class="bg-secondary-white fixed w-full z-20 top-0 start-0 border-b border-default">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">

        {{-- 1. Logo (Kiri) --}}
        <a href="{{ route('home') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{ asset('assets/images/logo_bengkod.svg') }}" class="h-8" alt="Bengkod Logo">
        </a>


        <form action="{{ route('home') }}" method="GET" class="hidden min-[530px]:block max-w-md mx-auto">
            <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="search" name="search" value="{{ request('search') }}"
                    class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-md focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                    placeholder="Search" />
                <button type="submit"
                    class="absolute end-1.5 bottom-1.5 text-white bg-button-primary-blue hover:to-button-primary-blue-hover box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-md text-xs px-3 py-1.5 focus:outline-none">Search</button>
            </div>
        </form>

        {{-- 2. Tombol Login & Register (Kanan) --}}
        <div class="flex gap-3 items-center">
            @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center gap-2 text-sm font-medium text-gray-900 focus:outline-none">
                        <span>Hi, {{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-100"
                        style="display: none;">

                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Profile
                        </a>

                        <a href="{{ route('my-orders.index') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Riwayat Pemesanan
                        </a>

                        @if (Auth::user()->is_admin)
                            <a href="{{ route('admin.categories.index') }}"
                                class="block px-4 py-2 text-sm text-blue-600 hover:bg-gray-100 font-semibold">
                                Dashboard Admin
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="hidden min-[480px]:block text-white bg-button-primary-blue hover:bg-button-primary-blue-hover font-medium rounded-md text-sm px-4 py-2 focus:outline-none transition-colors">
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="bg-button-primary-blue hover:bg-button-primary-blue-hover text-white min-[480px]:text-blue-900 min-[480px]:bg-button-secondary min-[480px]:hover:bg-button-secondary-hover  font-medium rounded-md text-sm px-4 py-2 focus:outline-none transition-colors">
                    Register
                </a>
            @endauth

        </div>

    </div>
</nav>
