@extends('layouts.admin')
@section('content')

    <div class="container-fluid space-y-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            @include('admin.partials.heading')
        </div>
        <div class="bg-gray-900 border border-gray-800/80 shadow-sm shadow-black/20 rounded-2xl overflow-hidden">
            @include('admin.partials.table-header')
            <div class="overflow-x-auto">
                <table class="table-list">
                    <thead>
                    <tr>
                        <th scope="col">
                            {{__('Heading')}}
                        </th>
                        <th scope="col"></th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($listings as $listing)
                        <tr>
                            <td>
                                <a class="text-sm font-medium text-gray-200 hover:text-primary-400 transition-colors"
                                   href="{{route('admin.'.$config['nav'].'.edit',$listing->id)}}">{{$listing->title}}</a>
                            </td>
                            <td>
                                <div class="flex items-center justify-end text-end gap-2 pr-4">
                                    <x-form-pulse.button-edit
                                        route="{{route('admin.'.$config['nav'].'.edit', $listing->id) }}"/>
                                    <x-form-pulse.button-delete
                                        route="{{route('admin.'.$config['nav'].'.destroy', $listing->id) }}"/>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="!px-6 !py-16 text-center">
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
