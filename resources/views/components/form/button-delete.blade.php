<form action="{{$route}}" method="POST" class="d-inline-block">
    @method('POST')
    @csrf
    <button type="submit" class="group inline-flex items-center justify-center h-9 w-9 rounded-lg bg-white/5 text-gray-300 hover:bg-red-500/15 hover:text-red-400 transition-colors" title="{{__('Delete')}}">
        <x-ui.icon name="delete" stroke-width="2" class="w-[18px] h-[18px]"/>
    </button>
</form>
