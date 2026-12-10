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
                            {{__('Heading')}}</th>
                        <th scope="col"></th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($listings as $listing)
                        <tr>
                            <td>

                                <a class="text-sm text-gray-600 dark:text-gray-200 flex items-center space-x-6 hover:underline"
                                   href="{{route('admin.'.$config['route'].'.edit',$listing->id)}}">
                                    {{$listing->title}}
                                </a>
                            </td>
                            <td>
                                <div class="flex items-center justify-end text-end space-x-5">
                                    <x-form-pulse.button-edit
                                        route="{{route('admin.'.$config['route'].'.edit', $listing->id) }}"/>
                                    <x-form-pulse.button-delete
                                        route="{{route('admin.'.$config['route'].'.destroy', $listing->id) }}"/>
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
