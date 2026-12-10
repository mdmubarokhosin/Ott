<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ 'Install' }}</title>
    <link rel="stylesheet" href="{{asset('assets/bootstrap-icons/bootstrap-icons.min.css')}}">
    <!-- Scripts -->
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{asset('assets/css/install.css')}}">
    <script>
        // Night mode is always on: the installer uses the dark theme.
        document.documentElement.classList.add('dark');
        try { localStorage.removeItem('dark-mode'); } catch (e) {}
    </script>
    <style>
        :root {
            @foreach(config('attr.colors.zinc') as $color => $value)
                {{'--color-gray-'.$color.':'.hexToRgb('#'.$value)}};
            @endforeach
            --color-primary-500: @if(config('settings.color')){{hexToRgb(config('settings.color'))}}@else{{hexToRgb('#8b5cf6')}}@endif;
            --inst-primary: @if(config('settings.color')){{hexToRgb(config('settings.color'))}}@else{{hexToRgb('#8b5cf6')}}@endif;
        }
    </style>
</head>
<body
    class="min-h-screen bg-white dark:bg-gray-950 flex flex-col relative">

<div class="inst-shell">
    <div class="inst-page @yield('page_width')">
        @yield('content')
    </div>

    <footer class="inst-foot">
        <i class="bi bi-shield-check"></i>
        {{ config('app.name', 'midnightPlay') }} &middot; Web Installer
    </footer>
</div>
</body>
</html>
