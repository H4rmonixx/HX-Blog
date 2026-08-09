@props(['active' => false])

@php
    
$classes = 'p-2 cursor-pointer rounded shrink-0 border border-gray-400 ';

if($active) $classes .= 'bg-sapphire-sky-700 hover:bg-sapphire-sky-800 active:bg-sapphire-sky-900 text-white ';
else $classes .= 'bg-sapphire-sky-50 hover:bg-sapphire-sky-100 active:bg-sapphire-sky-200 ';
    
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>