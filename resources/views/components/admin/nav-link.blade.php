@props(['active' => false, 'theme' => 'light'])

@php

$classes = 'flex items-center font-light shadow-md gap-2 px-2 py-1 rounded cursor-pointer relative ';
$classes .= ' ';

$classes .= match($theme){
    'light' => 'bg-white hover:bg-gray-100 active:bg-gray-200 after:bg-sapphire-sky-600 ',
    'dark' => 'bg-black/30 text-white hover:bg-black/40 active:bg-black/50 after:bg-white '
};

if($active) $classes .= 'border-2 after:absolute border-sapphire-sky-600 after:end-2 after:w-[8px] after:rounded-full after:h-[8px] ';

@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>