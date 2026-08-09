@props([
    'active' => false,
])

@php

$classes = [];
$classes[] = 'flex items-center text-sm cursor-pointer text-gray-700 hover:text-black';

if($active){
    $classes[] = 'border-l-2 sm:border-l-0 sm:border-b-2 ps-2 sm:ps-0 border-gray-900 text-gray-900';
}

@endphp

<a {{ $attributes->merge(['class' => implode(' ', $classes)]) }}>
    {{ $slot }}
</a>