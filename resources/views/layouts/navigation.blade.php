<nav x-data="{ open: false }" class="bg-white shadow-xl rounded-xl mt-6 mx-auto max-w-7xl px-6 py-4 border border-gray-200">
    <div class="flex justify-between items-center">
        <!-- Kiri: Logo + Menu -->
        <div class="flex items-center space-x-6">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/perpus.png') }}" class="h-6" alt="Logo">
            </a>

            <!-- Navigation Links (Desktop) -->
            <div class="hidden sm:flex space-x-6">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-800 hover:text-blue-600">
                    <i class="fas fa-chart-line mr-1"></i> {{ __('Dashboard') }}
                </x-nav-link>
                <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')" class="text-gray-800 hover:text-blue-600">
                    <i class="fas fa-book mr-1"></i> Buku
                </x-nav-link>
                <x-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')" class="text-gray-800 hover:text-blue-600">
                    <i class="fas fa-sync-alt mr-1"></i> Peminjaman
                </x-nav-link>
            </div>
        </div>

        <!-- Kanan: Dropdown User + Burger -->
        <div class="flex items-center space-x-4">
            <!-- User Info -->
            <div class="hidden sm:flex items-center space-x-3">
                <span class="text-gray-800 font-medium">{{ Auth::user()->name }}</span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm text-gray-800 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-user-circle text-xl"></i>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-gray-800 hover:text-blue-600">
                            <i class="fas fa-user-cog mr-2"></i> {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link 
                                :href="route('logout')" 
                                class="text-gray-800 hover:text-red-600 font-semibold"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fas fa-sign-out-alt mr-2"></i> {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="sm:hidden">
                <button @click="open = !open" class="text-gray-800 hover:text-blue-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden mt-4">
        <div class="bg-gray-100 text-gray-800 rounded-xl p-4 space-y-2 shadow-sm">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <i class="fas fa-chart-line mr-2"></i> Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')">
                <i class="fas fa-book mr-2"></i> Buku
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')">
                <i class="fas fa-sync-alt mr-2"></i> Peminjaman
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.edit')">
                <i class="fas fa-user-cog mr-2"></i> Profile
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
