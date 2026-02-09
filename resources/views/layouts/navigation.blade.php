<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- LEFT: Logo + Links -->
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Company Logo"
                             class="h-9 w-auto object-contain">
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link
                        :href="route('incoming.index')"
                        :active="request()->routeIs('incoming.*')">
                        Incoming
                    </x-nav-link>

                    <x-nav-link
                        :href="route('received.index')"
                        :active="request()->routeIs('received.*')">
                        Received
                    </x-nav-link>

                    <x-nav-link
                        :href="route('outgoing.index')"
                        :active="request()->routeIs('outgoing.*')">
                        Outgoing
                    </x-nav-link>

                    <x-nav-link
                        :href="route('rejected.index')"
                        :active="request()->routeIs('rejected.*')">
                        Rejected
                    </x-nav-link>

                    <x-nav-link
                        :href="route('history.index')"
                        :active="request()->routeIs('history.*')">
                        History
                    </x-nav-link>

                    <x-nav-link
                        :href="route('track.index')"
                        :active="request()->routeIs('track.*')">
                        Track
                    </x-nav-link>

                </div>
            </div>

            <!-- RIGHT: Profile Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-500 bg-white hover:text-blue-900 focus:outline-none transition">
                            <!-- Profile Picture -->
                            @if (Auth::user()->profile_picture)
                                <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" 
                                     alt="{{ Auth::user()->name }}" 
                                     class="h-6 w-6 rounded-full object-cover border border-gray-300 me-3">
                            @else
                                <img src="{{ asset('images/default-avatar.svg') }}" 
                                     alt="Default Avatar" 
                                     class="h-6 w-6 rounded-full object-cover border border-gray-300 me-3">
                            @endif
                            
                            <!-- User Name -->
                            <span>{{ Auth::user()->name }}</span>
                            
                            <!-- Dropdown Arrow -->
                            <svg class="fill-current h-4 w-4 ms-1" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="-me-3 flex items-center sm:hidden">
                <button @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-blue-900 hover:bg-gray-100 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</nav>