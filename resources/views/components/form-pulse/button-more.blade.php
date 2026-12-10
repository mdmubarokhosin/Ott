<div class="relative inline-flex" x-data="{ open: false }">
    <button
        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-[#9dabbe] hover:bg-white/5 hover:text-[#4e80ee] transition-colors"
        aria-haspopup="true"
        @click.prevent="open = !open" x-bind:aria-expanded="open" aria-expanded="false">
        <x-ui.icon name="menu-doth" stroke-width="1.5" class="w-4 h-4"/>
    </button>
    <div
        class="origin-top-right z-10 absolute right-0 top-full mt-2 w-56 rounded-xl p-2 text-sm pulse-popover"
        @click.outside="open = false" @keydown.escape.window="open = false" x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">
        <ul>{{$slot}}</ul>
    </div>
</div>
