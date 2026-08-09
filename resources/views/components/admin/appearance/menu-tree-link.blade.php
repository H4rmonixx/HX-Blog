@props(['item'])

<li class="select-none">

    <div class="p-2 w-full rounded bg-white border border-gray-300" x-data="{active: false}" @click.outside="active = false">
        <div class="flex items-center gap-2 cursor-pointer" @click="active = !active">
            <span>{{ $item->order }}</span>
            <span :class="{'font-bold': active}">{{ $item->label }}</span>
            @if (!$item->visible)
                <span class="text-xs text-red-400">(ukryty)</span>
            @endif
            @if ($item->children->count() > 0)
                <span class="px-1 bg-gray-200 rounded">{{ $item->children->count() }}</span>
            @endif
        </div>
        <div x-show="active" class="text-xs select-none py-1 flex items-center gap-5">
            <div class="flex items-center gap-2">
                <button @click="openItemModal({{ $item->id }})" class="text-blue-600 hover:text-blue-800 cursor-pointer flex items-center gap-0.5">
                    <x-icon name="pencil" class="size-3"></x-icon>
                    <span>Edytuj</span>
                </button>
                <button @click="openItemDeleteModal({{ $item->id }})" class="text-red-600 hover:text-red-800 cursor-pointer flex items-center gap-0.5">
                    <x-icon name="trash" class="size-3"></x-icon>
                    <span>Usuń</span>
                </button>
            </div>
            <div class="flex items-center gap-1">
                <button @click="reorderItem({{$item->id}}, -1)" class="cursor-pointer flex items-center text-green-800 hover:bg-gray-200 rounded">
                    <x-icon name="arrow-up" class="size-5"></x-icon>
                </button>
                <button @click="reorderItem({{$item->id}}, 1)" class="cursor-pointer flex items-center text-amber-800 hover:bg-gray-200 rounded">
                    <x-icon name="arrow-down" class="size-5"></x-icon>
                </button>
            </div>
        </div>
    </div>

    @if ($item->children->count() > 0)
        <ul class="space-y-1 pl-8 border-s border-gray-300 my-2">
            @foreach ($item->children as $child)
                <x-admin.appearance.menu-tree-link :item="$child"></x-admin.appearance.menu-tree-link>
            @endforeach
        </ul>
    @endif

</li>   