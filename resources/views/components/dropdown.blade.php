@props([
    'align' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white',
    'type' => 'standard',
])

@php
$alignmentClasses = match ($align) {
    'right' => 'ltr:origin-top-right rtl:origin-top-left end-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-left rtl:origin-top-right start-0', // LEFT
};
$positionClasses = match($type){
    'nav-link' => 'sm:absolute sm:z-50',
    default => 'absolute z-50',
};
$styleClasses = match($type){
    'nav-link' => 'rounded-sm sm:rounded-md sm:shadow-lg ring-1 ring-black ring-opacity-5',
    default => 'rounded-md ring-1 ring-black ring-opacity-5 shadow-lg',
};
$widthClasses = match($width){
    '48' => 'w-48',
    default => $width,
};
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open" class="cursor-pointer flex items-center justify-between shrink-0">
        {{ $trigger }}
        <x-icon name="chevron-down" class="h-3 w-3" ::class="{'hidden': open}"></x-icon>
        <x-icon name="chevron-up" class="h-3 w-3" ::class="{'hidden': ! open}"></x-icon>
    </div>
    <div 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="{{ $positionClasses }} {{ $alignmentClasses }} {{ $widthClasses }} mt-2"
        :class="{ 'hidden': ! open }"
        @click="open = false">

        <div class="{{ $styleClasses }} {{ $contentClasses }}">
            {{ $content }}
        </div>

    </div>
</div>