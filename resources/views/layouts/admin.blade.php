<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@if(isset($config['title'])){{$config['title']}}@else{{config('settings.title')}}@endif</title>
        <link rel="apple-touch-icon" sizes="180x180" href="{{asset('favicon/apple-touch-icon.png')}}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{asset('favicon/favicon-32x32.png')}}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{asset('favicon/favicon-16x16.png')}}">
        <link rel="manifest" href="{{asset('site.webmanifest')}}">
        <!-- Scripts -->
        @vite([
            'resources/scss/app.scss',
            'resources/js/app.js'
        ])
        <script>
            // Night mode is always on: the whole site uses the dark theme.
            document.querySelector('html').classList.add('dark');
            try { localStorage.removeItem('dark-mode'); } catch (e) {}
        </script>
    </head>
    <body class="pulse-app min-h-screen text-[#f8fafc]"
          x-data="adminShell({
              sidebar: @if(session('sidebar_state') === false) false @else true @endif
          })">

        <!-- Mobile sidebar backdrop (Pulse-UI sheet overlay) -->
        <div class="fixed inset-0 z-40 bg-black/30 backdrop-blur-[2px] lg:hidden"
             x-show="mobile" x-transition.opacity.duration.200ms x-cloak @click="mobile = false"></div>

        <!-- ======= App shell (Pulse-UI AdminLayout) ======= -->
        <div class="flex min-h-svh w-full">
            @include('admin.partials.sidenav')

            <!-- SidebarInset -->
            <main class="relative flex min-h-svh w-full flex-1 flex-col transition-[margin] duration-200 ease-linear lg:ml-64"
                  x-bind:class="sidebar ? 'lg:ml-64' : 'lg:ml-16'">
                @include('admin.partials.navbar')

                <div class="flex flex-1 flex-col p-4">
                    @yield('content')
                </div>

                @include('admin.partials.footer')
            </main>
        </div>

        <script>
            function adminShell(init) {
                return {
                    sidebar: init.sidebar,
                    mobile: false,
                    cookiePolicy: localStorage.getItem('cookiePolicy'),
                    init() {
                        try {
                            var saved = localStorage.getItem('pulse-sidebar');
                            if (saved !== null) this.sidebar = JSON.parse(saved);
                            this.sidebar = window.innerWidth >= 1024 ? this.sidebar : this.sidebar;
                        } catch (e) {}
                        this.$watch('cookiePolicy', val => localStorage.setItem('cookiePolicy', val));
                    },
                    toggleSidebar() {
                        this.sidebar = !this.sidebar;
                        try { localStorage.setItem('pulse-sidebar', JSON.stringify(this.sidebar)); } catch (e) {}
                    },
                    closeOnMobile() { this.mobile = false; }
                }
            }
            // Pulse-UI: Ctrl/⌘ + B toggles the sidebar
            document.addEventListener('keydown', function (e) {
                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'b') {
                    e.preventDefault();
                    var el = document.querySelector('body');
                    if (el && window.Alpine) {
                        var data = window.Alpine.$data(el);
                        if (data && 'toggleSidebar' in data) data.toggleSidebar();
                    }
                }
            });
        </script>
        <script src="{{asset('static/js/lazysizes.js')}}"></script>
        @stack('javascript')
        <x-ui.toast />
        @livewireStyles
        @livewireScriptConfig
    </body>
</html>
