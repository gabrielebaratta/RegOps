@props(['value' => '', 'id' => '', 'name' => '', 'rows' => '', 'required' => false, ])
<div>
    <label for="{{ $id }}"></label><textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
        @if($required) required @endif
    >{{ old($name, $value) }}</textarea>
</div>
