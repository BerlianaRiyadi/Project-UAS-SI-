<nav class="sticky top-0 z-30 bg-white border-b border-sky-100">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center gap-3">
                <!-- Tombol sidebar (layar kecil) -->
                <button @click="sidebarOpen = ! sidebarOpen" class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:bg-sky-50 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-500 text-white text-sm font-bold">SAN</span>
                    <span class="hidden sm:block font-bold text-sky-900 leading-tight">Senyum Anak Nusantara<br><span class="text-xs font-medium text-sky-600">Chapter Kediri</span></span>
                </a>

                <!-- Menu web profil (atas) -->
                <div class="hidden md:flex md:ms-8 space-x-8 sm:-my-px">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Beranda
                    </x-nav-link>
                    <x-nav-link :href="route('tentang')" :active="request()->routeIs('tentang')">
                        Tentang Kami
                    </x-nav-link>
                    <x-nav-link :href="route('dokumentasi')" :active="request()->routeIs('dokumentasi')">
                        Dokumentasi
                    </x-nav-link>
                </div>
            </div>

            <!-- Menu akun -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-600 bg-white hover:text-gray-800 focus:outline-none transition ease-in-out duration-150">
                            <div class="text-right">
                                <div class="max-w-[8rem] truncate">{{ Auth::user()->nama }}</div>
                                <div class="text-[11px] font-semibold uppercase tracking-wide text-sky-600">{{ Auth::user()->role }}</div>
                            </div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>