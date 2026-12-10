@extends('layouts.admin')
@section('content')
    <div class="container-fluid space-y-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">{{__('Tools')}}</h2>
                <div class="mt-2 h-1 w-10 rounded-full bg-gradient-to-r from-primary-500 to-primary-500/20"></div>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- Card -->
            <div class="group flex flex-col h-full bg-gray-900 border border-gray-800/80 shadow-sm shadow-black/20 rounded-2xl overflow-hidden hover:border-primary-500/40 transition-colors">
                <div class="h-40 flex flex-col justify-center items-center bg-gradient-to-br from-[#01b4e4]/20 via-[#01b4e4]/10 to-transparent border-b border-gray-800/80">
                    <svg class="w-14 h-14 text-[#01b4e4] group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 10 10h-10V2z"/><path d="M12 2v10h10A10 10 0 0 0 12 2z" fill="currentColor" opacity=".25"/></svg>
                </div>
                <div class="p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-white">
                        Themoviedb
                    </h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Import movies, TV shows and peoples automatically from themoviedb.org.
                    </p>
                </div>
                <div class="mt-auto flex border-t border-gray-800/80 divide-x divide-gray-800/80">
                    <a class="w-full py-3.5 px-4 inline-flex justify-center items-center gap-2 font-medium bg-gray-950/40 text-gray-300 align-middle hover:bg-gray-800/60 hover:text-white transition-colors text-sm"
                       href="{{route('admin.tmdb.settings')}}">
                        {{__('Config')}}
                    </a>
                    <a class="w-full py-3.5 px-4 inline-flex justify-center items-center gap-2 font-medium bg-gray-950/40 text-gray-300 align-middle hover:bg-gray-800/60 hover:text-white transition-colors text-sm"
                       href="{{route('admin.tmdb.show')}}">
                        {{__('View tool')}}
                    </a>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="group flex flex-col h-full bg-gray-900 border border-gray-800/80 shadow-sm shadow-black/20 rounded-2xl overflow-hidden hover:border-primary-500/40 transition-colors">
                <div class="h-40 flex flex-col justify-center items-center bg-gradient-to-br from-[#e54b4d]/20 via-[#e54b4d]/10 to-transparent border-b border-gray-800/80">
                    <svg class="w-14 h-14 text-[#e54b4d] group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </div>
                <div class="p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-white">
                        One Signal
                    </h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Send push notifications to your subscribers when new content is added.
                    </p>
                </div>
                <div class="mt-auto flex border-t border-gray-800/80 divide-x divide-gray-800/80">
                    <a class="w-full py-3.5 px-4 inline-flex justify-center items-center gap-2 font-medium bg-gray-950/40 text-gray-300 align-middle hover:bg-gray-800/60 hover:text-white transition-colors text-sm"
                       href="{{route('admin.onesignal.settings')}}">
                        {{__('Config')}}
                    </a>
                    <a class="w-full py-3.5 px-4 inline-flex justify-center items-center gap-2 font-medium bg-gray-950/40 text-gray-300 align-middle hover:bg-gray-800/60 hover:text-white transition-colors text-sm"
                       href="{{route('admin.onesignal.show')}}">
                        {{__('View tool')}}
                    </a>
                </div>
            </div>
            <!-- End Card -->

        </div>
        <!-- End Grid -->
    </div>
@endsection
