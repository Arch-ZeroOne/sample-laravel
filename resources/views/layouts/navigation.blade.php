@php
    $navItems = [
        [
            'name' => 'Dashboard',
            'route' => 'dashboard',
            'icon' =>
                'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        ],
        [
            'name' => 'Vehicles',
            'route' => 'vehicles.index',
            'icon' =>
                'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        ],
        ['name' => 'Parking Slots', 'route' => 'parking-slots.index', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
        [
            'name' => 'Rates',
            'route' => 'rates.index',
            'icon' =>
                'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'name' => 'Tickets',
            'route' => 'tickets.index',
            'icon' =>
                'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        ],
        [
            'name' => 'Payments',
            'route' => 'payments.index',
            'icon' => 'M3 10h18M6 14h12m-6-8v16M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z',
        ],
    ];
@endphp

<aside x-data="{
    open: window.innerWidth >= 1024,
    toggleSidebar() {
        this.open = !this.open;
        if (this.open && window.innerWidth < 1024) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    },
    closeOnMobile() {
        if (window.innerWidth < 1024 && this.open) {
            this.open = false;
            document.body.style.overflow = '';
        }
    }
}" x-init="window.addEventListener('resize', () => { closeOnMobile() })" @click.away="if (window.innerWidth < 1024 && open) open = false"
    :class="open ? 'w-64' : 'w-16'"
    class="fixed lg:relative z-30 h-screen bg-white border-r border-gray-200 flex flex-col transition-all duration-300 ease-in-out shadow-sm">

    {{-- Toggle button --}}
    <button @click="toggleSidebar()"
        class="absolute -right-3 top-6 z-20 flex items-center justify-center w-6 h-6 rounded-full bg-white border border-gray-300 shadow-md hover:bg-gray-50">
        <svg :class="open ? 'rotate-180' : ''" class="w-3 h-3 text-gray-600 transition-transform duration-300"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    {{-- Logo / Brand (changed to "Babo Parking" with custom icon) --}}
    <div class="flex items-center h-16 px-4 border-b border-gray-100 overflow-hidden">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
            {{-- New custom icon: parking sign --}}
            <svg class="h-8 w-auto text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z M9 8h4a2 2 0 010 4h-4 M9 12h2m-2 4h4" />
            </svg>
            <span x-show="open" x-transition class="text-lg font-bold text-gray-800 whitespace-nowrap">
                Babao Parking
            </span>
        </a>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
        @foreach ($navItems as $item)
            @php
                $isActive = request()->routeIs($item['route']);
                $url = $item['route'] === '#' ? '#' : route($item['route']);
            @endphp
            <a href="{{ $url }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-150
                {{ $isActive ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}" />
                </svg>
                <span x-show="open" x-transition class="whitespace-nowrap">{{ __($item['name']) }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Divider --}}
    <div class="mx-3 border-t border-gray-100"></div>

    {{-- User & Logout --}}
    <div class="p-3" x-data="{ profileOpen: false }">
        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false"
            class="flex items-center gap-3 w-full px-2 py-2 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
            <span
                class="shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 text-xs font-semibold uppercase">
                {{ substr(Auth::user()->name, 0, 2) }}
            </span>
            <span x-show="open" x-transition class="flex flex-col items-start min-w-0">
                <span class="text-sm font-medium text-gray-800 truncate w-full">{{ Auth::user()->name }}</span>
                <span class="text-xs text-gray-400 truncate w-full">{{ Auth::user()->email }}</span>
            </span>
            <svg x-show="open && !profileOpen" class="w-4 h-4 text-gray-400 shrink-0 ml-auto" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
            <svg x-show="open && profileOpen" class="w-4 h-4 text-gray-400 shrink-0 ml-auto" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>

        <div x-show="profileOpen" x-transition @click.outside="profileOpen = false"
            class="absolute bottom-full left-3 right-3 mb-2 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-20">
            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                {{ __('Profile') }}
            </a>
            <form method="POST" action="{{ route('logout') }}" id="logout-form-sidebar">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>

        {{-- ** NEW: Inline Logout Button (always visible when sidebar is expanded) ** --}}
        <div x-show="open" x-transition class="mt-3 pt-2 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}" id="logout-form-inline">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 w-full px-2 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Overlay for mobile when sidebar is open --}}
<div x-show="open && window.innerWidth < 1024" x-transition.opacity.duration.300ms
    class="fixed inset-0 bg-black/50 z-20 lg:hidden" @click="open = false; document.body.style.overflow = ''">
</div>
