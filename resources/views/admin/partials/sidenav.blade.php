{{-- ============================================================
   Pulse-UI AppSidebar clone (shadcn sidebar, Dark Blue Nebula)
   - Desktop: fixed 16rem, collapsible to 4rem (Ctrl+B / trigger),
     hover on the collapsed rail expands it as an overlay
   - Mobile (<lg): off-canvas sheet + backdrop
   ============================================================ --}}
<aside data-slot="psidebar"
       class="fixed inset-y-0 left-0 z-40 flex flex-col w-[18rem] -translate-x-full lg:translate-x-0 lg:w-64 transition-transform duration-200 ease-in-out lg:transition-[width] lg:ease-linear"
       x-bind:class="(mobile ? '!translate-x-0 ' : '') + (!sidebar ? 'pside-collapsed' : '')">

    <div data-slot="sidebar-inner"
         class="pulse-sidebar-inner flex h-full w-full flex-col"
         x-bind:class="!sidebar && 'lg:hover:z-50 lg:hover:shadow-[0_10px_30px_-10px_rgba(0,0,0,0.45)]'">

        {{-- SidebarHeader: logo tile + title + subtitle (h-16, border-b) --}}
        <a href="{{route('admin.index')}}"
           class="pside-header flex h-16 shrink-0 items-center justify-center border-b border-white/10 px-2 overflow-hidden hover:no-underline">
            <span class="flex aspect-square w-8 h-8 shrink-0 items-center justify-center rounded-lg bg-[#4e80ee] text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4" aria-hidden="true">
                    <path d="M22.036 2.11a1 1 0 0 1 1.055.234l.11.11a1 1 0 0 1 .234 1.055l-6.5 16.5a1 1 0 0 1-1.842.039l-3.5-8a1 1 0 0 1 .473-1.267zM3.936 6.936a1 1 0 0 1 1.065-.163l8 3.645a1 1 0 0 1 .51 1.318l-3.5 8a1 1 0 0 1-1.842-.039l-4.5-11.5a1 1 0 0 1 .267-1.26z"/>
                </svg>
            </span>
            <span class="pside-label grid flex-1 min-w-0 text-left text-sm leading-tight ml-2 whitespace-nowrap">
                <span class="truncate font-semibold text-[#f8fafc]">{{config('settings.title')}}</span>
                <span class="truncate text-xs text-[#9dabbe]">{{__('Admin Panel')}}</span>
            </span>
        </a>

        {{-- SidebarContent --}}
        <div class="flex-1 overflow-y-auto overflow-x-hidden"
             x-data="{selected: @if(isset($config['nav'])){{"'".$config['nav']."'"}}@else{{"'main'"}}@endif}">

            <nav class="flex min-h-full flex-col w-full px-2 py-2">
                @foreach (config('attr.admin') as $key => $value)
                    @if (isset($value['header']) AND $value['header'] == 'true')
                        {{-- SidebarGroupLabel --}}
                        <div class="pside-label flex h-8 shrink-0 items-center rounded-md px-2 text-xs font-medium text-[#f8fafc]/70 whitespace-nowrap {{$value['class'] ?? ''}}">
                            {{__($value['title'])}}
                        </div>

                    @elseif (isset($value['line']) AND $value['line'] == 'true')
                        <div class="my-2 border-t border-white/10 {{$value['class'] ?? ''}}"></div>

                    @elseif (isset($value['type']) AND $value['type'] == 'link')
                        {{-- Single link item --}}
                        <div class="relative flex w-full min-w-0 flex-col">
                            <a href=""
                               data-active="false"
                               class="pulse-menu-button flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm h-8 border border-transparent hover:bg-white/5 hover:text-[#f8fafc] transition-colors whitespace-nowrap">
                                @if(isset($value['icon']))
                                    <x-ui.icon name="{{$value['icon']}}" class="w-[1.125rem] h-[1.125rem] shrink-0 text-[#9dabbe]" stroke="currentColor" stroke-width="1.75"/>
                                @endif
                                <span class="pside-label flex-1 truncate">{{__($value['title'])}}</span>
                            </a>
                        </div>

                    @else
                        @php
                            $groupActive = isset($value['menu'])
                                ? (collect($value['menu'])->keys()->contains(fn ($k) => request()->routeIs($k) || request()->routeIs($k.'.*')) || request()->routeIs($key) || request()->routeIs($key.'.*'))
                                : (request()->routeIs($key) || request()->routeIs($key.'.*'));
                        @endphp
                        <div class="relative flex w-full min-w-0 flex-col" x-data="{open: @if(isset($value['menu']) && $groupActive) true @else false @endif}">
                            {{-- SidebarMenuButton --}}
                            @if (isset($value['menu']))
                            <button type="button"
                                    data-active="{{ $groupActive ? 'true' : 'false' }}"
                                    class="pulse-menu-button flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm h-8 border border-transparent hover:bg-white/5 hover:text-[#f8fafc] transition-colors whitespace-nowrap"
                                    @click="selected !== '{{$value['nav']}}' ? (selected = '{{$value['nav']}}', open = true) : (open = !open)">
                                    @if(isset($value['icon']))
                                        <x-ui.icon name="{{$value['icon']}}" class="w-[1.125rem] h-[1.125rem] shrink-0 text-[#9dabbe] group-hover:text-[#4e80ee]" stroke="currentColor" stroke-width="1.75"/>
                                    @endif
                                    <span class="pside-label flex-1 truncate">{{__($value['title'])}}</span>
                                    <svg class="pside-label w-3.5 h-3.5 shrink-0 text-[#9dabbe] transition-transform duration-200"
                                         x-bind:class="open && 'rotate-90'"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6"/>
                                    </svg>
                            </button>
                            @else
                            <a href="@if (Route::has($key)){{ route($key) }}@endif"
                               data-active="{{ $groupActive ? 'true' : 'false' }}"
                               class="pulse-menu-button flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm h-8 border border-transparent hover:bg-white/5 hover:text-[#f8fafc] transition-colors whitespace-nowrap"
                               @click="closeOnMobile()">
                                    @if(isset($value['icon']))
                                        <x-ui.icon name="{{$value['icon']}}" class="w-[1.125rem] h-[1.125rem] shrink-0 text-[#9dabbe]" stroke="currentColor" stroke-width="1.75"/>
                                    @endif
                                    <span class="pside-label flex-1 truncate">{{__($value['title'])}}</span>
                            </a>
                            @endif

                            {{-- Collapsible submenu (Pulse-UI CollapsibleContent) --}}
                            @if (isset($value['menu']))
                                <ul class="mx-3.5 flex min-w-0 flex-col gap-1 border-l border-white/10 px-2.5 py-0.5"
                                    x-collapse x-cloak>
                                    @foreach ($value['menu'] as $subKey => $subValue)
                                        <li>
                                            <a class="flex h-7 min-w-0 items-center gap-2 overflow-hidden rounded-md px-2 text-sm whitespace-nowrap transition-colors {{ request()->routeIs($subKey) ? 'bg-white/5 text-[#f8fafc] font-medium' : 'text-[#9dabbe] hover:bg-white/5 hover:text-[#f8fafc]' }}"
                                               href="@if (Route::has($subKey)){{ route($subKey) }}@endif"
                                               @click="closeOnMobile()">
                                                <span class="flex-1 truncate">{{__($subValue['title'])}}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif
                @endforeach
            </nav>
        </div>

        {{-- SidebarFooter: NavUser (h-16, border-t) --}}
        <div class="pside-footer flex h-16 shrink-0 items-center border-t border-white/10 p-2">
            <div class="relative w-full" x-data="{ open: false }">
                <button type="button"
                        class="flex w-full items-center gap-2 overflow-hidden rounded-lg border border-white/10 bg-white/5 px-2 py-1.5 text-left text-sm transition-colors hover:bg-[rgba(59,130,246,0.10)] whitespace-nowrap"
                        aria-haspopup="true"
                        x-bind:aria-expanded="open"
                        @click.prevent="open = !open">
                    <span class="relative shrink-0">
                        {!! gravatar(Auth::user()->name,Auth::user()->avatarurl,'h-8 w-8 rounded-lg bg-[#4e80ee] text-[11px] font-bold flex items-center justify-center text-white ring-2 ring-white/10') !!}
                        <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border-2 border-[#0a101f] bg-emerald-500"></span>
                    </span>
                    <span class="pside-label grid flex-1 min-w-0 text-left text-sm leading-tight">
                        <span class="truncate font-semibold text-[#f8fafc]">{{Auth::user()->name}}</span>
                        <span class="truncate text-xs text-[#9dabbe]">{{Auth::user()->email}}</span>
                    </span>
                    <svg class="pside-label w-4 h-4 shrink-0 text-[#9dabbe]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m7 15 5 5 5-5M7 9l5-5 5 5"/>
                    </svg>
                </button>

                {{-- User dropdown (Pulse-UI UserMenuContent) --}}
                <div class="absolute bottom-full mb-2 left-0 w-56 rounded-xl p-2 text-sm z-50 pulse-popover"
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
                    <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('profile.liked',['username'=>Auth::user()->username])}}">
                        {{__('Liked')}}
                    </a>
                    <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('profile.watchlist',['username'=>Auth::user()->username])}}">
                        {{__('Watchlist')}}
                    </a>
                    @if(config('settings.subscription') == 'active')
                        <div class="my-1 h-px bg-white/10"></div>
                        <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('subscription.billing')}}">
                            {{__('Billing')}}
                        </a>
                        <a class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm text-[#e2e8f0] hover:bg-white/5" href="{{route('subscription.index')}}">
                            {{__('Subscription')}}
                        </a>
                    @endif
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
    </div>
</aside>
