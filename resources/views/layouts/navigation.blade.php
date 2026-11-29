<nav x-data="{ open: false }" class="bg-slate-800 border-b border-slate-700 text-slate-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-lg bg-stone-100 text-slate-800 flex items-center justify-center shadow-sm group-hover:bg-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-sm font-bold tracking-tight text-white">Nintendo</span>
                            <span class="block text-[10px] uppercase tracking-widest text-slate-400">Admin Pustaka</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex h-16 items-center">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center h-full px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-stone-200 text-white font-semibold' : 'border-transparent text-slate-300 hover:text-white hover:border-slate-500' }}">
                        {{ __('Dashboard') }}
                    </a>
                    <a href="{{ route('kategori.index') }}"
                       class="inline-flex items-center h-full px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('kategori.*') ? 'border-stone-200 text-white font-semibold' : 'border-transparent text-slate-300 hover:text-white hover:border-slate-500' }}">
                        {{ __('Kategori Buku') }}
                    </a>
                    <a href="{{ route('buku.index') }}"
                       class="inline-flex items-center h-full px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('buku.*') ? 'border-stone-200 text-white font-semibold' : 'border-transparent text-slate-300 hover:text-white hover:border-slate-500' }}">
                        {{ __('Data Buku') }}
                    </a>
                    <a href="{{ route('anggota.index') }}"
                       class="inline-flex items-center h-full px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('anggota.*') ? 'border-stone-200 text-white font-semibold' : 'border-transparent text-slate-300 hover:text-white hover:border-slate-500' }}">
                        {{ __('Data Anggota') }}
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown & Portal Link -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <a href="{{ url('/') }}"
                   class="px-3 py-1.5 rounded-md border border-slate-600 text-xs font-medium text-slate-200 hover:bg-slate-700 hover:text-white transition">
                    Lihat Portal &rarr;
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-200 bg-slate-700/70 hover:bg-slate-700 border border-slate-600 focus:outline-none transition">
                            <span class="w-6 h-6 rounded-full bg-stone-100 text-slate-800 text-xs font-bold flex items-center justify-center">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <div>{{ Auth::user()->name }}</div>

                            <svg class="fill-current h-4 w-4 text-neutral-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-neutral-300 hover:text-white hover:bg-neutral-800 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-neutral-900 border-t border-neutral-800">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-red-600 text-white' : 'text-neutral-300 hover:bg-neutral-800' }}">{{ __('Dashboard') }}</a>
            <a href="{{ route('kategori.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('kategori.*') ? 'bg-red-600 text-white' : 'text-neutral-300 hover:bg-neutral-800' }}">{{ __('Kategori Buku') }}</a>
            <a href="{{ route('buku.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('buku.*') ? 'bg-red-600 text-white' : 'text-neutral-300 hover:bg-neutral-800' }}">{{ __('Data Buku') }}</a>
            <a href="{{ route('anggota.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('anggota.*') ? 'bg-red-600 text-white' : 'text-neutral-300 hover:bg-neutral-800' }}">{{ __('Data Anggota') }}</a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-neutral-800 px-4">
            <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
            <div class="font-medium text-sm text-neutral-400">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-neutral-300 hover:text-white">{{ __('Profile') }}</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="block py-2 text-sm text-red-400 hover:text-red-300">
                        {{ __('Log Out') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>
