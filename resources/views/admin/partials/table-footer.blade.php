{{-- Pulse-UI CardFooter --}}
<div class="flex flex-wrap gap-3 justify-between items-center border-t border-white/10 p-4 sm:p-6">
    <p class="text-sm text-[#9dabbe]">
        {{ __('Showing :from - :to of :total', ['from' => (int)$listings->firstItem(), 'to' => (int)$listings->lastItem(), 'total' => (int)$listings->total()]) }}
    </p>
    {{ $listings->onEachSide(0)->links('admin.partials.pagination') }}
</div>
