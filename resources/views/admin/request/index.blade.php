@extends('layouts.admin')
@section('content')
    <div class="container-fluid space-y-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            @include('admin.partials.heading')
        </div>
        <div class="bg-gray-900 border border-gray-800/80 shadow-sm shadow-black/20 rounded-2xl overflow-hidden">
            @include('admin.partials.table-header')
            <div class="overflow-auto lg:overflow-visible">
                <table class="table-list">
                    <thead>
                    <tr>
                        <th scope="col">
                            {{__('Report')}}
                        </th>
                        <th scope="col" class="hidden md:table-cell">
                            {{__('Status')}}
                        </th>
                        <th scope="col"></th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($listings as $listing)
                        <tr>
                            <td>
                                <a class="text-sm text-gray-200 flex items-center gap-x-4 group"
                                   href="{{route('admin.'.$listing->type.'.create', ['tmdb_id' => $listing->tmdb_id])}}">
                                    <div
                                        class="aspect-[2/3] rounded-lg w-12 overflow-hidden relative shrink-0 ring-1 ring-inset ring-white/10">
                                        <img src="{{$listing->image}}"
                                             class="absolute inset-0 object-cover" loading="lazy">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-white group-hover:text-primary-400 transition-colors mb-1 truncate">{{$listing->title}}</div>
                                        <div class="text-xs text-gray-500">{{$listing->type}}</div>
                                    </div>
                                </a>
                            </td>
                            <td class="hidden md:table-cell">
                                <div class="text-xs text-gray-400">
                                    {{$listing->request}}
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center justify-end text-end gap-2 pr-4">
                                    <x-form-pulse.button-edit
                                        route="{{route('admin.'.$listing->type.'.create', ['tmdb_id' => $listing->tmdb_id]) }}"/>
                                    <x-form-pulse.button-delete
                                        route="{{route('admin.'.$config['nav'].'.destroy', $listing->id) }}"/>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="!px-6 !py-16 text-center">
                                <div class="text-sm text-gray-500">{{__('Nothing found')}}</div>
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
