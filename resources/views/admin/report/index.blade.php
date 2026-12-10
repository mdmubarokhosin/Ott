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
                    <thead class="">
                    <tr>
                        <th scope="col">
                            {{__('Report')}}</th>
                        <th scope="col">
                            {{__('Status')}}</th>
                        <th scope="col"></th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($listings as $listing)
                        <tr>
                            <td>
                                <a class="text-sm text-gray-600 dark:text-gray-200 flex items-center space-x-6 group"
                                   href="{{route('admin.'.$config['nav'].'.edit',$listing->id)}}">
                                    <div
                                        class="aspect-[2/3] bg-gray-100 rounded-md w-14 overflow-hidden relative">
                                        <img src="{{$listing->postable->imageurl}}"
                                             class="absolute inset-0 object-cover">
                                    </div>
                                    <div class="">
                                        <div
                                            class="font-medium group-hover:underline mb-2">{{$listing->postable->title}}</div>
                                        <div
                                            class="text-xs text-gray-400 dark:text-gray-500">{{Str::limit($listing->postable->overview,80)}}</div>
                                    </div>
                                </a>
                            </td>
                            <td>
                                <div class="text-xs text-gray-400 dark:text-gray-400">
                                    @if($listing->status == 'solved')
                                        <span
                                            class="rounded-md px-2 py-1 text-[10px] font-medium text-white bg-green-600">{{__('Solved')}}</span>
                                    @elseif($listing->status == 'pending')
                                        <span
                                            class="rounded-md px-2 py-1 text-[10px] font-medium text-white bg-orange-600">{{__('Pending')}}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center justify-end text-end space-x-5">
                                    <x-form-pulse.button-edit
                                        route="{{route('admin.'.$config['nav'].'.edit', $listing->id) }}"/>
                                    <x-form-pulse.button-delete
                                        route="{{route('admin.'.$config['nav'].'.destroy', $listing->id) }}"/>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                @include('admin.partials.table-footer')
            </div>
        </div>
    </div>
@endsection
