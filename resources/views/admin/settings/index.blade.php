@extends('layouts.admin')
@section('content')
    <div class="container-fluid space-y-5" x-data="{ nav: 'general'}">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">{{$config['title'] ?? __('Settings')}}</h2>
                <div class="mt-2 h-1 w-10 rounded-full bg-gradient-to-r from-primary-500 to-primary-500/20"></div>
            </div>
        </div>
        <div class="bg-gray-900 border border-gray-800/80 shadow-sm shadow-black/20 rounded-2xl px-6 py-6">
        <form method="post" enctype="multipart/form-data">
            @csrf
            <div
                class="border-b pb-3 border-gray-800/80">
                <ul class="flex gap-x-3 whitespace-nowrap overflow-x-auto sm:overflow-x-visible">
                    @if(count($tab) > 0 )
                        @foreach($tab as $key)
                            <li>
                                <a href="#"
                                   class="w-full py-2.5 px-5 inline-flex justify-center items-center gap-4 text-sm font-medium text-center text-gray-400 rounded-full hover:bg-white/5 hover:text-white transition-colors"
                                   :class="{ 'bg-primary-500/15 !text-primary-400 hover:!bg-primary-500/15': nav === '{{$key['nav']}}'}"
                                   @click="nav = '{{$key['nav']}}'">
                                    {{ __($key['title']) }}
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
            <div class="py-6">
                @if(count($tab) > 0 )
                    @foreach($tab as $key)
                        <div class="" :class="{ 'active': nav === '{{$key['nav']}}' }"
                             x-show.transition.in.opacity.duration.600="nav === '{{$key['nav']}}'">
                            @include('admin.settings.'.$key['nav'])
                        </div>
                    @endforeach
                @endif
                <x-form-pulse.primary class="max-w-xs w-full">{{__('Save change')}}</x-form-pulse.primary>
            </div>
        </form>
        </div>
    </div>
    <x-form-pulse.tinymce/>
@endsection
