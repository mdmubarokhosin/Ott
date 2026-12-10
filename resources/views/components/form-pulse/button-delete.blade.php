{{-- Pulse-UI ghost icon action (destructive hover) --}}
<form action="{{$route}}" method="POST" class="d-inline-block">
    @method('POST')
    @csrf
    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-[#9dabbe] hover:bg-[rgba(239,68,67,0.12)] hover:text-[#ef4443] transition-colors" title="{{__('Delete')}}">
        <x-ui.icon name="delete" stroke-width="2" class="w-4 h-4"/>
    </button>
</form>
