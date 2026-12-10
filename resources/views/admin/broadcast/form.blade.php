@extends('layouts.admin')
@section('content')
    <div class="container-fluid space-y-5" x-data="post()">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-xl lg:text-2xl font-semibold tracking-tight text-[#f8fafc]">{{$config['title'] ?? __('Live broadcast')}}</h1>
                <p class="mt-1 text-sm text-[#9dabbe]">{{__('Fill in the details below to save this content')}}</p>
            </div>
            <a href="{{route('admin.'.$config['nav'].'.index')}}" class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 rounded-lg border border-white/15 bg-white/[0.045] px-2.5 text-sm font-medium text-[#f8fafc] transition-all hover:bg-white/[0.10] select-none">
                <x-ui.icon name="left" class="w-4 h-4" stroke="currentColor"/>
                {{__('Back to list')}}
            </a>
        </div>
        <form method="post" class="flex flex-col xl:flex-row gap-8 xl:gap-14 pulse-card p-4 sm:p-6" enctype="multipart/form-data">
            <div class="min-w-0 flex-1">
                @csrf

                <div class="mb-5">
                    <x-form-pulse.label for="title" :value="__('Title')"/>
                    <x-form-pulse.input id="title" class="block mt-1 w-full" type="text" name="title"
                                  value="{{ old('title', isset($listing) ? $listing->title : '') }}" size="lg"
                                  required placeholder="{{__('Title')}}"/>
                    <x-form-pulse.error :messages="$errors->get('title')" class="mt-2"/>
                    <div class="flex items-center text-xs mt-2">
                        <span class="font-medium text-[#9dabbe] mr-2">Permalink</span>
                        <span class="text-[#9dabbe]">{{url('/').'/'}}</span>
                        <input type="text" name="slug"
                               class="font-medium border-0 py-0 text-xs px-1 inline-flex text-[#4e80ee] bg-transparent focus:ring-0 w-auto placeholder-[#55607a]"
                               placeholder="slug"
                               value="{{ old('slug', isset($listing) ? $listing->slug : '') }}">
                    </div>
                </div>
                <div class="mb-5">
                    <x-form-pulse.label for="overview" :value="__('Overview')"/>
                    <x-form-pulse.textarea name="overview" placeholder="{{__('Overview')}}" rows="4">{{ old('overview', isset($listing) ? $listing->overview : '') }}</x-form-pulse.textarea>
                    <x-form-pulse.error :messages="$errors->get('overview')" class="mt-2"/>
                </div>


                <div class="mb-4">
                    <template x-for="(video, index) in videos" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-x-6 rounded-xl bg-white/[0.03] border border-white/10 p-4 mb-3">
                            <input type="hidden" x-bind:name="`video[${index}][id]`" x-model="video.id">
                            <div class="col-span-3">
                                <div class="mb-4">
                                    <x-form-pulse.select x-model="video.type" x-bind:name="`video[${index}][type]`">
                                        <option value="">{{__('Choose')}}</option>
                                        @foreach(config('attr.streams') as $key => $value)
                                            <option value="{{$key}}">{{__($value)}}</option>
                                        @endforeach
                                    </x-form-pulse.select>
                                </div>
                            </div>
                            <div class="col-span-3">
                                <div class="mb-4">
                                    <x-form-pulse.input type="text" name="video[][label]"
                                                  placeholder="{{__('Label')}}" x-model="video.label" x-bind:name="`video[${index}][label]`"/>
                                </div>
                            </div>
                            <div class="col-span-4">
                                <div class="mb-4">
                                    <x-form-pulse.input type="text" name="video[][link]"
                                                  placeholder="{{__('http://')}}" x-model="video.link" x-bind:name="`video[${index}][link]`"/>
                                </div>
                            </div>
                            <div class="col-span-2">
                                <x-form-pulse.secondary type="button" @click="removeVideoField(index,video.id)"
                                                  class="w-full">{{__('Remove')}}</x-form-pulse.secondary>
                            </div>
                        </div>
                    </template>
                    <x-form-pulse.secondary type="button" @click="addVideoField()"
                                      class="w-full">{{__('Add new')}}</x-form-pulse.secondary>
                </div>

                <hr class="my-6 lg:my-10 border-white/10">
                <div class="mb-5">
                    <x-form-pulse.label for="meta_title" :value="__('Meta Title')"/>
                    <x-form-pulse.input id="meta_title" class="block mt-1 w-full" type="text" name="meta_title"
                                  value="{{ old('meta_title', isset($listing) ? $listing->meta_title : '') }}"
                                  placeholder="{{__('Meta Title')}}"/>
                    <x-form-pulse.error :messages="$errors->get('meta_title')" class="mt-2"/>
                </div>
                <div class="mb-5">
                    <x-form-pulse.label for="meta_description" :value="__('Meta Description')"/>
                    <x-form-pulse.textarea name="meta_description"
                                     placeholder="{{__('Meta Description')}}">{{ old('meta_description', isset($listing) ? $listing->meta_description : '') }}</x-form-pulse.textarea>
                    <x-form-pulse.error :messages="$errors->get('description')" class="mt-2"/>
                </div>
                <div class="mb-5">
                    <x-form-pulse.label for="information" :value="__('Information box')"/>
                    <x-form-pulse.input id="information" class="block mt-1 w-full" type="text" name="arguments[information]"
                                  value="{{ old('information', isset($listing->arguments->information) ? $listing->arguments->information : '') }}"
                                  placeholder="{{__('Information box')}}"/>
                    <div
                        class="text-xs text-[#7f8ea8] mt-2">{{__('Alternative title is used for the translation of the content into your language.')}}</div>
                    <x-form-pulse.error :messages="$errors->get('information')" class="mt-2"/>
                </div>
            </div>
            <div class="w-full xl:max-w-xs shrink-0">

                <div class="flex items-center justify-center w-full mb-5" x-data="{imageUrl:'{{isset($listing->image) ? asset(config('attr.poster.path').$listing->image) : ''}}'}">
                    <label for="image-file"
                           class="flex flex-col items-center justify-center w-full aspect-square border-2 border-dashed rounded-xl cursor-pointer bg-white/[0.03] hover:bg-white/[0.06] border-white/15 hover:border-[#4e80ee]/60 relative transition-colors">

                        <div class="flex flex-col items-center justify-center pt-5 pb-6 relative">
                            <x-ui.icon name="upload" fill="currentColor" class="w-8 h-8 text-[#55607a] mb-5"/>
                            <p class="mb-2 text-sm text-[#9dabbe] font-medium">{{__('Click to upload or drag')}}</p>
                            <p class="text-xs text-[#55607a]">PNG or JPG
                                (Size. {{config('attr.poster.broadcast_size_x').'x'.config('attr.poster.broadcast_size_y')}}
                                )</p>
                        </div>
                        <!-- Show the image -->
                        <template x-if="imageUrl">
                            <img :src="imageUrl"
                                 class="object-cover w-full aspect-square absolute inset-0 rounded-lg"
                            >
                        </template>

                        <!-- Show the gray box when image is not available -->
                        <template x-if="!imageUrl">
                            <div
                                class="object-cover w-full aspect-square absolute inset-0 rounded-lg"
                            ></div>
                        </template>
                        <input name="image" id="image-file" type="file" class="hidden" accept="image/*" x-ref="image"
                               @change="imageViewer().fileChosen">
                    </label>
                </div>
                <div class="flex items-center justify-center w-full mb-5" x-data="{imageUrl:'{{isset($listing->cover) ? asset(config('attr.poster.path').$listing->cover) : ''}}'}">
                    <label for="cover-file"
                           class="flex flex-col items-center justify-center w-full aspect-video border-2 border-dashed rounded-xl cursor-pointer bg-white/[0.03] hover:bg-white/[0.06] border-white/15 hover:border-[#4e80ee]/60 relative transition-colors">

                        <div class="flex flex-col items-center justify-center pt-5 pb-6 relative">
                            <x-ui.icon name="upload" fill="currentColor" class="w-8 h-8 text-[#55607a] mb-5"/>
                            <p class="mb-2 text-sm text-[#9dabbe] font-medium">{{__('Click to upload or drag')}}</p>
                            <p class="text-xs text-[#55607a]">PNG or JPG
                                (Size. {{config('attr.poster.broadcast_cover_size_x').'x'.config('attr.poster.broadcast_cover_size_y')}}
                                )</p>
                        </div>
                        <!-- Show the image -->
                        <template x-if="imageUrl">
                            <img :src="imageUrl"
                                 class="object-cover w-full aspect-video absolute inset-0 rounded-lg"
                            >
                        </template>

                        <!-- Show the gray box when image is not available -->
                        <template x-if="!imageUrl">
                            <div
                                class="object-cover w-full aspect-video absolute inset-0 rounded-lg"
                            ></div>
                        </template>
                        <input name="cover" id="cover-file" type="file" class="hidden" accept="image/*" x-ref="image"
                               @change="imageViewer().fileChosen">
                    </label>
                </div>
                <div class="mb-5">
                    <x-form-pulse.label for="status" :value="__('Status')"/>
                    <x-form-pulse.select name="status" id="status">
                        <option value="publish" @if(isset($listing->status) AND $listing->status == 'publish')
                            {{'selected'}}
                            @endif>{{__('Publish')}}</option>
                        <option value="draft" @if(isset($listing->status) AND $listing->status == 'draft')
                            {{'selected'}}
                            @endif>{{__('Draft')}}</option>
                    </x-form-pulse.select>
                    <x-form-pulse.error :messages="$errors->get('status')" class="mt-2"/>
                </div>
                <div class="mb-5">
                    <x-form-pulse.label for="advanced" :value="__('Advanced')"/>
                    <div class="flex items-center space-x-4 mt-2">
                        <x-form-pulse.switch type="checkbox" id="featured" name="featured" value="active"
                                       :checked="isset($listing) AND $listing->featured == 'active' ? true : false"/>
                        <x-form-pulse.label for="featured" class="md:mb-0 cursor-pointer font-normal"
                                      :value="__('Show featured')"/>
                    </div>
                    <div class="flex items-center space-x-4 mt-2">
                        <x-form-pulse.switch type="checkbox" id="member" name="member" value="active"
                                       :checked="isset($listing) AND $listing->member == 'active' ? true : false"/>
                        <x-form-pulse.label for="member" class="md:mb-0 cursor-pointer font-normal"
                                      :value="__('Exclusive to subscriber')"/>
                    </div>
                    <div class="flex items-center space-x-4 mt-2">
                        <x-form-pulse.switch type="checkbox" id="comment" name="comment" value="active"
                                       :checked="isset($listing) AND $listing->comment == 'active' ? true : false"/>
                        <x-form-pulse.label for="comment" class="md:mb-0 cursor-pointer font-normal"
                                      :value="__('Closed comment')"/>
                    </div>
                </div>
                <x-form-pulse.primary class="w-full mt-5">{{__('Save change')}}</x-form-pulse.primary>
            </div>
        </form>

    </div>
    @push('javascript')
        <script src="{{asset('static/js/jquery.js')}}" type="text/javascript"></script>
        <script src="{{asset('static/js/select.js')}}" type="text/javascript"></script>

        <script>

            function post() {
                return {
                    imageUrl :null,
                    videos: {!! isset($fetch['videos']) ? "JSON.parse('".addslashes(json_encode($fetch['videos'], JSON_UNESCAPED_SLASHES))."')" : '[]' !!},
                    removeVideoField(index,videoId = null) {
                        this.videos.splice(index, 1);
                        if (videoId) {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': '{{csrf_token()}}'
                                }
                            });
                            $.ajax({
                                url: '{{route('admin.'.$config['route'].'.video.destroy')}}?id=' + videoId,
                                type: 'DELETE',
                                dataType: 'json',
                                success: function(response) {
                                }
                            });
                        }
                    },
                    addVideoField() {
                        this.videos.push({
                            type: '',
                            link: ''
                        });
                    },
                    imageViewer(src = '') {
                        return {
                            fileChosen(event) {
                                this.imageViewer().fileToDataUrl(event, src => this.imageUrl = src)
                            },
                            fileToDataUrl(event, callback) {
                                if (!event.target.files.length) return

                                let file = event.target.files[0],
                                    reader = new FileReader()

                                reader.onload = e => callback(e.target.result)
                                reader.readAsDataURL(file)
                            }
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection
