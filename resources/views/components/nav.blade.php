@props(['orientation' => ''])

@php
    
$classes = 'flex flex-wrap gap-x-3 gap-y-2';
$classes .= match($orientation) {
    'row' => ' flex-row items-center',
    'column' => ' flex-col',
    default => ''
}

@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>

    @foreach($menu->rootItems as $item)
        @if($item->children->isNotEmpty())
            
            <x-nav-dropdown :menuItem="$item" width="w-full sm:w-36"></x-nav-dropdown>

        @else

            <x-nav-link>{{ $item->label }}</x-nav-link>

        @endif
    @endforeach

</div>