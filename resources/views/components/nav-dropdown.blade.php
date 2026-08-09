@props([
    'align' => 'right',
    'width' => 'w-46',
    'menuItem' => null,
    'dropdownLinkStyles' => '!bg-transparent',
])

@php
$alignClasses = match ($align) {
    'next-right' => 'origin-top-left top-0 start-full -mt-1',
    'next-left' => 'origin-top-right top-0 end-full -mt-1',
    'right' => 'origin-top-left start-0 mt-2',
    'left' => 'origin-top-right end-0 mt-2',
    default => '',
};
$alignNextAttribute = match($align) {
    'right' => 'next-right',
    'left' => 'next-left',
    default => $align,
};

@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        <x-nav-link class="{{ $dropdownLinkStyles }}" ::class="{ 'bg-gray-100 font-bold': open }">
            <div class="flex w-full shrink-0 items-center justify-between">
                <span>{{ $menuItem->label }}</span>
                <x-icon name="chevron-down" class="h-3 w-3" x-show="open"></x-icon>
                <x-icon name="chevron-up" class="h-3 w-3" x-show="!open"></x-icon>
            </div>
        </x-nav-link>
    </div>
    <div class="sm:absolute sm:z-50 sm:mt-0 mt-1 {{ $alignClasses }} {{ $width }}"
    :class="{ 'hidden': ! open }">

        <div class="bg-white border border-gray-300 rounded p-2 sm:p-0">

            @foreach($menuItem->children as $child)

                @php

                if($child->hasParent()){
                    $dropdownLinkStyles = 'p-2 hover:bg-gray-100';
                }

                @endphp 

                @if($child->children->isNotEmpty())
                    
                    <x-nav-dropdown
                    :menuItem="$child"
                    :align="$alignNextAttribute"
                    :width="$width"
                    :dropdownLinkStyles="$dropdownLinkStyles"
                    ></x-nav-dropdown>

                @else

                    <x-nav-link :class="$dropdownLinkStyles">{{ $child->label }}</x-nav-link>

                @endif

            @endforeach

        </div>  

    </div>
</div>