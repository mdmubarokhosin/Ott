{{-- ============================================================
   Pulse-UI Header clone (sticky glass header, h-16, border-b)
   SidebarTrigger + quick links + right icon buttons + user menu
   ============================================================ --}}
<header class="pulse-header sticky top-0 inset-x-0 z-30 flex h-16 w-full shrink-0 items-center gap-2 border-b border-white/10 transition-all duration-200 text-sm">

    {{-- SidebarTrigger (Pulse-UI PanelLeft ghost button) --}}
    <button type="button"
            class="hidden lg:inline-flex w-9 h-9 items-center justify-center rounded-lg text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors"
            @click.stop="toggleSidebar()" aria-label="{{__('Toggle Sidebar')}}"
            x-bind:data-sidebar-open="sidebar">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="18" height="18" x="3" y="3" rx="2"/>
            <path d="M9 3v18"/>
        </svg>
    </button>

    {{-- Mobile: open the sheet --}}
    <button type="button"
            class="lg:hidden inline-flex w-9 h-9 items-center justify-center rounded-lg text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors"
            @click.stop="mobile = !mobile" aria-label="{{__('Menu')}}"
            x-bind:aria-expanded="mobile">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>
        </svg>
    </button>

    {{-- Quick links (Pulse-UI header-quick-link) --}}
    <div class="hidden md:flex items-center gap-1">
        <a href="{{route('admin.index')}}"
           class="inline-flex h-8 items-center rounded-lg px-2.5 text-sm font-medium text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors">{{__('Dashboard')}}</a>
        <a href="{{route('admin.movie.index')}}"
           class="inline-flex h-8 items-center rounded-lg px-2.5 text-sm font-medium text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors">{{__('Movie')}}</a>
        <a href="{{route('admin.tv.index')}}"
           class="inline-flex h-8 items-center rounded-lg px-2.5 text-sm font-medium text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors">{{__('TV Show')}}</a>
        <a href="{{route('admin.broadcast.index')}}"
           class="inline-flex h-8 items-center rounded-lg px-2.5 text-sm font-medium text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors">{{__('Live broadcast')}}</a>
    </div>

    <div class="ml-auto flex items-center gap-1">
        {{-- Search (focuses the listing search, Pulse-UI GlobalSearch chip) --}}
        <button type="button"
                class="inline-flex h-9 items-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-3 text-sm text-[#9dabbe] hover:bg-white/5 hover:text-white transition-colors"
                @click="$nextTick(() => { var i = document.querySelector('input[x-ref=\'searchInput\']'); if (i) { i.focus(); } })">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <span class="hidden sm:block">{{__('Search')}}</span>
            <span class="hidden sm:flex items-center gap-1 font-sans text-[10px] font-medium text-[#7f8ea8]">
                <kbd class="border border-white/10 rounded px-1 py-0.5 bg-white/5">Ctrl</kbd>
                <kbd class="border border-white/10 rounded px-1.5 py-0.5 bg-white/5">Q</kbd>
            </span>
        </button>

        {{-- Cache clear --}}
        <a class="inline-flex w-9 h-9 items-center justify-center rounded-lg text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors"
           href="{{route('admin.cache.clear')}}" data-tippy-content="{{__('Clear cache')}}">
            <x-ui.icon name="delete" class="w-4 h-4" stroke="currentColor" stroke-width="1.75"/>
        </a>
        {{-- View site --}}
        <a href="{{route('index')}}" target="_blank"
           class="inline-flex w-9 h-9 items-center justify-center rounded-lg text-[#e2e8f0] hover:bg-white/5 hover:text-white transition-colors"
           data-tippy-content="{{__('View site')}}">
            <x-ui.icon name="external" class="w-4 h-4" stroke="currentColor"/>
        </a>

        <div class="w-px h-5 bg-white/10 hidden sm:block mx-1"></div>

        {{-- UserDropdown (Pulse-UI) --}}
        <div class="relative inline-flex" x-data="{ open: false }">
            <button type="button"
                    class="inline-flex h-9 items-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-1.5 hover:bg-white/5 transition-colors"
                    aria-haspopup="true" x-bind:aria-expanded="open" @click.prevent="open = !open">
                {!! gravatar(Auth::user()->name,Auth::user()->avatarurl,'h-7 w-7 rounded-full bg-[#4e80ee] text-[10px] font-bold flex items-center justify-center text-white') !!}
                <span class="hidden md:block max-w-[10rem] truncate text-sm font-medium text-[#f8fafc]">{{Auth::user()->name}}</span>
                <svg class="w-3.5 h-3.5 text-[#9dabbe]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m7 15 5 5 5-5M7 9l5-5 5 5"/>
                </svg>
            </button>
            <div class="absolute right-0 top-full mt-2 w-56 rounded-xl p-2 text-sm z-50 pulse-popover"
                 x-show="open" x-cloak
                 @click.outside="open = false" @keydown.escape.window="open = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0" style="display: none;">
                <div class="flex items-center gap-3 px-2 py-2">
                    {!! gravatar(Auth::user()->name,Auth::user()->avatarurl,'h-9 w-9 rounded-lg bg-[#4e80ee] text-[11px] font-bold flex items-center justify-center text-white ring-2 ring-white/10') !!}
                    <div class="grid min-w-0 flex-1 text-left text-sm leading-tight">
                        <span class="truncate font-semibold text-[#f8fafc]">{{Auth::user()->name}}</span>
                        <span class="truncate text-xs text-[#9dabbe]">{{Auth::user()->email}}</span>
                    </div>
                </div>
                <div class="my-1 h-px bg-white/10"></div>
                <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('profile',Auth::user()->username)}}">
                    {{__('My profile')}}
                </a>
                <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('profile.history',['username'=>Auth::user()->username])}}">
                    {{__('Watch history')}}
                </a>
                <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('profile.watchlist',['username'=>Auth::user()->username])}}">
                    {{__('Watchlist')}}
                </a>
                <div class="my-1 h-px bg-white/10"></div>
                <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('settings')}}">
                    {{__('Settings')}}
                </a>
                <a class="mt-1 flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#ef4443] hover:bg-[rgba(239,68,67,0.10)]" href="{{route('logout')}}">
                    {{__('Logout')}}
                </a>
            </div>
        </div>
    </div>
</header>
