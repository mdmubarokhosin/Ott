@extends('layouts.admin')
@section('content')

    <div class="container-fluid space-y-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            @include('admin.partials.heading')
        </div>
        {{-- Pulse-UI Card + data table --}}
        <div class="pulse-card overflow-hidden">
            @include('admin.partials.table-header')
            <div class="overflow-auto lg:overflow-visible">
                <table class="table-list">
                    <thead>
                    <tr>
                        <th scope="col" class="!px-6">
                            {{__('Title')}}
                        </th>
                        <th scope="col" class="hidden md:table-cell">{{__('Status')}}</th>
                        <th scope="col" class="w-1"></th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($listings as $listing)
                        <tr>
                            <td class="!px-6">

                                <a class="text-sm text-[#e2e8f0] flex items-center gap-x-4 group"
                                   href="{{route('admin.'.$config['nav'].'.edit',$listing->id)}}">
                                    <div
                                        class="aspect-[2/3] bg-[#0b111e] rounded-lg w-12 overflow-hidden relative shrink-0 ring-1 ring-inset ring-white/10">
                                        <img src="{{$listing->imageurl}}"
                                             class="absolute inset-0 object-cover" loading="lazy">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-[#f8fafc] group-hover:text-[#4e80ee] transition-colors mb-1 truncate">{{$listing->title}}</div>
                                        <div class="text-xs text-[#9dabbe] max-w-md truncate">{{Str::limit($listing->overview,100)}}</div>
                                    </div>
                                </a>
                            </td>
                            <td class="hidden md:table-cell">
                                {{-- Pulse-UI badges --}}
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($listing->status == 'publish')
                                        <span class="pulse-badge bg-emerald-500/15 text-emerald-400">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>{{__('Publish')}}
                                        </span>
                                    @else
                                        <span class="pulse-badge bg-white/10 text-[#9dabbe]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#7f8ea8]"></span>{{__('Draft')}}
                                        </span>
                                    @endif
                                    @if($listing->featured == 'active')
                                        <span class="pulse-badge bg-[rgba(78,128,238,0.15)] text-[#6c94f1]">{{__('Featured')}}</span>
                                    @endif
                                    @if($listing->slider == 'active')
                                        <span class="pulse-badge bg-[rgba(78,128,238,0.15)] text-[#6c94f1]">{{__('Slider')}}</span>
                                    @endif
                                    @if($listing->member == 'active')
                                        <span class="pulse-badge bg-amber-500/15 text-amber-400">{{__('Subscriber')}}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center justify-end text-end gap-1 pr-4">
                                    @if($listing->type == 'tv')
                                        <x-form-pulse.button-episode
                                            route="{{route('admin.episode.index', ['post_id' => $listing->id]) }}" routeEpisode="{{route('admin.episode.create', ['post_id' => $listing->id]) }}"/>
                                    @endif
                                    <x-form-pulse.button-show
                                        route="{{route($listing->type, $listing->slug) }}"/>
                                    <x-form-pulse.button-edit
                                        route="{{route('admin.'.$config['nav'].'.edit', $listing->id) }}"/>
                                    <x-form-pulse.button-delete
                                        route="{{route('admin.'.$config['nav'].'.destroy', $listing->id) }}"/>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="!px-6 !py-16 text-center">
                                <div class="text-sm text-[#9dabbe]">{{__('Nothing found')}}</div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                @include('admin.partials.table-footer')
            </div>
        </div>
    </div>
@endsection
