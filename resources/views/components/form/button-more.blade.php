<div class="relative inline-flex" x-data="{ open: false }">
    <button
        class="group inline-flex items-center justify-center h-9 w-9 rounded-lg bg-white/5 text-gray-300 hover:bg-primary-500/15 hover:text-primary-400 transition-colors"
        aria-haspopup="true"
        @click.prevent="open = !open" :aria-expanded="open" aria-expanded="false">
        <x-ui.icon name="more" stroke-width="1.5" class="w-[18px] h-[18px]"/>
    </button>
    <div
        class="origin-top-right z-10 absolute inset-x-0 top-16 mt-px bg-gray-900 py-3 w-56 sm:px-3 lg:top-full left-auto right-0 lg:mt-3 lg:-mr-1.5 rounded-xl shadow-2xl shadow-black/50 border border-gray-800 text-sm"
        @click.outside="open = false" @keydown.escape.window="open = false" x-show="open"
        x-transition:enter="transition ease-out duration-200 transform"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-out duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <ul>{{$slot}}</ul>
    </div>
</div>
