<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    @php
                        $dashboardRoute = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard');
                    @endphp

                    <a href="{{ $dashboardRoute }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Navigation Links -->
                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Admin Dashboard') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders')">
                            {{ __('Manage Orders') }}
                        </x-nav-link>

                        <x-nav-link :href="route('orders.create')" :active="request()->routeIs('orders.create')">
                            {{ __('Create Order') }}
                        </x-nav-link>

                         <x-nav-link :href="route('admin.exports.index')" :active="request()->routeIs('admin.exports')">
                            {{ __('Export Center') }}
                        </x-nav-link>

                        <!-- Customer Dropdown -->
                        <!-- Customer Dropdown (inline with other nav links) -->
                        <div x-data="{ open: false }" class="relative flex items-center">
                            <button @click="open = !open" type="button"
                                class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
                                Customers
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute z-50 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                                <div class="py-1">
                                    <a href="{{ route('admin.users.create') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users.create') ? 'font-semibold' : '' }}">
                                        Add Customer
                                    </a>
                                    <a href="{{ route('admin.users') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users') ? 'font-semibold' : '' }}">
                                        Manage Customers
                                    </a>
                                </div>
                            </div>               
                        </div>
                    @endif

                    @if(Auth::user()->role === 'customer')
                        <x-nav-link :href="route('customer.dashboard')" :active="request()->routeIs('customer.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <!-- Products link Dropdown -->
                        <!-- Products link Dropdown (inline with other nav links) -->
                        <div x-data="{ open: false }" class="relative flex items-center">
                            <button @click="open = !open" type="button"
                                class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
                                Lenses Type
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute z-50 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                                <div class="py-1">
                                    <br><br>
                                    <a href="{{ route('customer.orders.create', ['type' => 'STOCK']) }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users.create') ? 'font-semibold' : '' }}">
                                        STOCK LENSES
                                    </a>
                                    <a href="{{ route('customer.orders.create', ['type' => 'RX']) }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users') ? 'font-semibold' : '' }}">
                                        RX LENSES
                                    </a>
                                    <a href="{{ route('customer.orders.create', ['type' => 'SPINEL']) }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users') ? 'font-semibold' : '' }}">
                                        SPINEL LENSES
                                    </a>
                                </div>
                            </div>               
                        </div>

                        <x-nav-link :href="route('customer.orders')" :active="request()->routeIs('customer.orders')">
                            {{ __('Past Orders') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @php
                $dashboardRoute = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard');
            @endphp

            @if(Auth::user()->role === 'customer')

                <x-responsive-nav-link :href="route('customer.dashboard')"
                    :active="request()->routeIs('customer.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('customer.orders')" :active="request()->routeIs('customer.orders')">
                    {{ __('Past Orders') }}
                </x-responsive-nav-link>
                {{-- Order Creation - always visible --}}
                <x-responsive-nav-link :href="route('customer.orders.create')"
                    :active="request()->routeIs('customer.orders.create')">
                    {{ __('Create Order') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'admin')

                <x-responsive-nav-link :href="route('orders.create')" :active="request()->routeIs('orders.create')">
                    {{ __('Create Order') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Admin Dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders')">
                    {{ __('Manage Orders') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>