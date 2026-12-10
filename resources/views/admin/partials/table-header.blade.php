{{-- Pulse-UI CardHeader + toolbar --}}
<div class="flex flex-col gap-4 border-b border-white/10 p-4 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid auto-rows-min items-start gap-1">
            <h2 class="text-base leading-snug font-medium text-[#f8fafc]">{{ $config['title'] ?? $title ?? '' }}</h2>
            <p class="text-sm text-[#9dabbe]">{{ __('Manage and organize your :name', ['name' => strtolower($config['title'] ?? $title ?? '')]) }}</p>
        </div>
        @if(!empty($config['create']))
            <a href="{{route('admin.'.$config['route'].'.create')}}"
               class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#4e80ee] px-2.5 text-sm font-medium whitespace-nowrap text-white transition-all hover:bg-[rgba(78,128,238,0.8)] select-none">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>{{__('Add new')}}</span>
            </a>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-3">
        @if(isset($config['filter']))
            @include('admin.filter.'.$config['route'])
        @endif
        <div class="relative flex-1 min-w-[180px]">
            <form method="get" action="{{route('admin.'.$config['route'].'.index')}}" class="relative flex-1 text-[#9dabbe]"
                  @keydown.window.ctrl.q="$refs.searchInput.focus();">
                <div class="absolute left-3 top-1/2 -translate-y-1/2">
                    <x-ui.icon name="search" class="w-4 h-4" stroke="currentColor" stroke-width="1.75"/>
                </div>
                <x-form-pulse.input type="text" name="q" placeholder="{{__('Search')}} .."
                              class="!h-8 !rounded-lg !pl-10 !pr-14"
                              x-ref="searchInput"/>
                <div class="font-sans text-[10px] text-[#7f8ea8] font-medium flex items-center gap-1 absolute right-3 top-1/2 -translate-y-1/2">
                    <span class="border border-white/10 rounded px-1 py-0.5 bg-white/5">Ctrl</span>
                    <span class="border border-white/10 rounded px-1.5 py-0.5 bg-white/5">Q</span>
                </div>
            </form>
        </div>
    </div>
</div>
