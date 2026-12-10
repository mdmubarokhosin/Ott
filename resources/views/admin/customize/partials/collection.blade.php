<div class="mb-5">
    <x-form-pulse.label for="title" :value="__('Heading')"/>
    <x-form-pulse.input id="title" class="block mt-1 w-full" type="text" name="module[{{$module->id}}][title]"
                  value="{{ isset($module->title) ? $module->title : null }}"
                  placeholder="{{__('Heading')}}"/>
</div>
<div class="mb-5">
    <x-form-pulse.label for="limit" :value="__('Limit')"/>
    <x-form-pulse.input id="limit" class="block mt-1 w-full" type="text" name="module[{{$module->id}}][arguments][limit]"
                  value="{{ isset($module->arguments->limit) ? $module->arguments->limit : null }}"
                  placeholder="{{__('Limit')}}"/>
</div>

<div class="flex items-center space-x-4 mt-2">
    <x-form-pulse.switch type="checkbox" id="status{{$module->id}}" name="module[{{$module->id}}][status]" value="active"
                   :checked="isset($module) AND $module->status == 'active' ? true : false"/>
    <x-form-pulse.label for="status{{$module->id}}" class="md:mb-0 cursor-pointer font-normal"
                  :value="__('Active')"/>
</div>
