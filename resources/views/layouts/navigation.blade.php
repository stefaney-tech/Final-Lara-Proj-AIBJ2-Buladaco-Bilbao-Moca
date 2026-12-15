@php
    // [label, route name, active pattern]
    $links = [
        ['Dashboard',  'dashboard',        'dashboard'],
        ['Products',   'products.index',   'products.*'],
        ['Categories', 'categories.index', 'categories.*'],
        ['Inventory',  'inventory.index',  'inventory.*'],
        ['Sales',      'sales.index',      'sales.*'],
        ['Reports',    'reports.index',    'reports.*'],
        ['Staff',      'staff.index',      'staff.*'],
        ['POS',        'pos.index',        'pos.*'],
    ];

    $isAdmin = Auth::user()->isAdmin();

    // Shared frosted-glass surface for the nav pill bar, user badge and gear button
    $glass = 'border border-white/35 bg-white/[0.14] backdrop-blur-xl';
@endphp

<nav x-data="{
        open: false,
        time: '',
        tick() {
            this.time = new Date().toLocaleTimeString('en-US', {
                hour: 'numeric', minute: '2-digit', timeZone: 'Asia/Manila'
            });
        }
    }"
    x-init="tick(); setInterval(() => tick(), 30000)"
    class="sticky top-0 z-50 border-b border-white/20 bg-white/[0.06] backdrop-blur-xl print:hidden">

    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4 lg:h-24">

            {{-- LEFT: Brand --}}
            <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3">

                <x-lately-logo size="h-10 w-10" />

                <div>
                    <p class="font-serif text-3xl font-bold leading-none text-white">Lately.</p>
                    <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.2em] text-white/90">
                        Café Management
                    </p>
                </div>
            </a>

            {{-- CENTER: Navigation pills (desktop) --}}
            <div class="hidden items-center gap-0.5 rounded-2xl p-1 lg:flex {{ $glass }}">
                @foreach ($links as [$label, $routeName, $pattern])
                    @if ($routeName !== 'staff.index' || $isAdmin)
                        @php $active = request()->routeIs($pattern); @endphp

                        <a href="{{ route($routeName) }}"
                            @if ($active) aria-current="page" @endif
                            class="flex items-center gap-2 rounded-xl px-2 py-2 text-xs font-medium transition xl:px-3.5 xl:text-sm
                            {{ $active
                                ? 'bg-[#1B1613] text-white shadow'
                                : 'text-white/90 hover:bg-white/20 hover:text-white' }}">
                            {{-- Small green dot keeps POS recognizable when it isn't the active page --}}
                            @if ($routeName === 'pos.index' && ! $active)
                                <span class="h-1.5 w-1.5 rounded-full bg-[#98C370]"></span>
                            @endif
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </div>

            {{-- RIGHT: User badge + settings (desktop) --}}
            <div class="hidden items-center gap-2 lg:flex">

                <div class="flex items-center gap-3 rounded-2xl py-2 pl-2 pr-4 text-left {{ $glass }}">
                    <x-user-avatar :user="Auth::user()" class="h-10 w-10 text-sm" />

                    {{-- Keep each identity line nowrap and truncated to prevent overlap. --}}
                    <span class="hidden min-w-0 max-w-[11rem] xl:block">
                        <span class="block truncate whitespace-nowrap text-sm font-semibold leading-tight text-white">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="block truncate whitespace-nowrap text-[11px] capitalize leading-tight text-white/90">
                            {{ Auth::user()->role }}
                        </span>
                        <span class="mt-0.5 flex items-center gap-1 whitespace-nowrap text-[10px] leading-tight text-white/90">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#98C370]"></span>
                            <span>Signed in • <span x-text="time"></span></span>
                        </span>
                    </span>
                </div>

                {{-- Settings menu --}}
                <div x-data="{ openSettings: false }" @click.outside="openSettings = false"
                    @keydown.escape.window="if (openSettings) { openSettings = false; $refs.settingsTrigger.focus() }" class="relative">
                    <button type="button" aria-label="Settings" aria-haspopup="menu"
                        aria-controls="settings-menu" :aria-expanded="openSettings.toString()"
                        x-ref="settingsTrigger" @click="openSettings = !openSettings"
                        class="flex h-12 w-12 items-center justify-center rounded-2xl text-white transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#88B063] {{ $glass }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                            <circle cx="12" cy="12" r="3" />
                            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                        </svg>
                    </button>

                    <div id="settings-menu" x-show="openSettings" x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        role="menu"
                        class="absolute right-0 z-50 mt-3 w-72 rounded-3xl border border-white/40 bg-[#F4F7F0]/90 p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-2xl">
                        <div role="group" class="mb-1 flex items-center gap-3 rounded-2xl bg-white/45 p-3">
                            <x-user-avatar :user="Auth::user()" class="h-10 w-10 text-sm" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-[#1B1613]">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-[#5A6352]">{{ Auth::user()->email }}</p>
                                <span class="mt-1 inline-flex rounded-full bg-[#88B063]/20 px-2.5 py-0.5 text-[11px] font-semibold capitalize text-[#2A3A1D]">
                                    {{ Auth::user()->role }}
                                </span>
                            </div>
                        </div>

                        @if ($isAdmin)
                            <a href="{{ route('profile.edit') }}#profile-information" role="menuitem"
                                class="flex items-start gap-3 rounded-2xl px-3 py-2.5 text-sm text-[#1B1613] transition hover:bg-white/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#88B063]">
                                <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-[#5A6352]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21a7 7 0 0 1 14 0" />
                                </svg>
                                <span>
                                    <span class="block font-medium">Profile Information</span>
                                    <span class="mt-0.5 block text-xs text-[#5A6352]">Name and email address</span>
                                </span>
                            </a>

                            <a href="{{ route('profile.edit') }}#update-password" role="menuitem"
                                class="flex items-start gap-3 rounded-2xl px-3 py-2.5 text-sm text-[#1B1613] transition hover:bg-white/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#88B063]">
                                <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-[#5A6352]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <span>
                                    <span class="block font-medium">Password &amp; Security</span>
                                    <span class="mt-0.5 block text-xs text-[#5A6352]">Update your password</span>
                                </span>
                            </a>

                            <a href="{{ route('staff.index') }}" role="menuitem"
                                class="flex items-start gap-3 rounded-2xl px-3 py-2.5 text-sm text-[#1B1613] transition hover:bg-white/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#88B063]">
                                <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-[#5A6352]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="10" cy="7" r="4" />
                                    <path d="M20 8v6m3-3h-6" />
                                </svg>
                                <span>
                                    <span class="block font-medium">Manage Staff</span>
                                    <span class="mt-0.5 block text-xs text-[#5A6352]">Staff accounts and access</span>
                                </span>
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}" role="menuitem"
                                class="flex items-start gap-3 rounded-2xl px-3 py-2.5 text-sm text-[#1B1613] transition hover:bg-white/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#88B063]">
                                <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-[#5A6352]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21a7 7 0 0 1 14 0" />
                                </svg>
                                <span>
                                    <span class="block font-medium">My Profile</span>
                                    <span class="mt-0.5 block text-xs text-[#5A6352]">View your account details</span>
                                </span>
                            </a>
                        @endif

                        <div role="separator" class="my-2 border-t border-[#1B1613]/10"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" role="menuitem"
                                class="flex w-full items-center gap-3 rounded-2xl px-3 py-2.5 text-left text-sm text-[#9A3412] transition hover:bg-[#D95D39]/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D95D39]">
                                <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 17l5-5-5-5M15 12H3" />
                                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                                </svg>
                                <span class="font-medium">Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile hamburger --}}
            <button @click="open = !open" type="button" aria-label="Toggle menu"
                class="inline-flex items-center justify-center rounded-xl p-2 text-white transition hover:bg-white/20 focus:outline-none lg:hidden {{ $glass }}">
                <svg x-show="!open" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-cloak x-transition
        class="border-t border-white/35 bg-[#F4F7F0]/95 text-[#1B1613] backdrop-blur-xl lg:hidden">

        <div class="space-y-1 px-4 py-4">
            @foreach ($links as [$label, $routeName, $pattern])
                @if ($routeName !== 'staff.index' || $isAdmin)
                    <a href="{{ route($routeName) }}"
                        class="block rounded-xl px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs($pattern)
                            ? 'bg-[#1B1613] text-white'
                            : 'text-[#1B1613]/85 hover:bg-[#1B1613]/[0.06]' }}">
                        {{ $routeName === 'pos.index' ? 'Point of Sale (POS)' : $label }}
                    </a>
                @endif
            @endforeach
        </div>

        <div class="border-t border-white/15 px-4 py-4">
            <div class="mb-3 flex items-center gap-3">
                <x-user-avatar :user="Auth::user()" class="h-10 w-10 text-sm" />
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-[#1B1613]">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-[#1B1613]/70">{{ Auth::user()->email }}</p>
                    <p class="text-xs font-semibold capitalize text-[#4A6636]">{{ Auth::user()->role }}</p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
                class="block rounded-2xl px-4 py-3 text-sm font-medium text-[#1B1613] transition hover:bg-white/70">
                Profile Settings
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="mt-1 block w-full rounded-2xl px-4 py-3 text-left text-sm font-medium text-[#9A3412] transition hover:bg-[#D95D39]/15">
                    Log Out
                </button>
            </form>
        </div>
    </div>

</nav>
