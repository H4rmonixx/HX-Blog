@php

$classes = 'px-3 py-3 md:px-6 flex gap-1 flex-nowrap overflow-x-auto scrollbar-thin';

$tabs = [
    ['route' => 'admin.appearance', 'label' => __('admin.template')],
    ['route' => 'admin.appearance.menu', 'label' => __('admin.menu')],
];

@endphp

<div class="shadow-md">
    <div {{ $attributes->merge(['class' => $classes]) }}>
        @foreach($tabs as $tab)
            <x-admin.appearance.tabs-link :href="route($tab['route'])" :active="request()->routeIs($tab['route'])">
                {{ $tab['label'] }}
            </x-admin.appearance.tabs-link>
        @endforeach
    </div>
</div>

