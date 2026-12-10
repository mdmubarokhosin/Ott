<div class="min-w-0">
    <h1 class="text-xl lg:text-2xl font-semibold tracking-tight text-[#f8fafc]">
        {{$config['title'] ?? $title ?? ''}}
    </h1>
    <p class="mt-1 text-sm text-[#9dabbe]">{{__('Manage your :name here', ['name' => strtolower($config['title'] ?? $title ?? '')])}}</p>
</div>
