<nav x-data="{ open: false }" class="relative" {{ $attributes }}>

    <div class="bg-sapphire-sky-900 text-white shadow flex items-center justify-between gap-4 py-3 px-4 md:hidden">
        <div class="flex gap-3 items-center">
            <x-admin.system-logo class="w-6"></x-admin.system-logo>
            <div>Systems</div>
        </div>
        <div @click="open = !open" class="md:hidden">
            <x-icon name="menu" class="cursor-pointer size-6 active:bg-white/20 rounded"></x-icon>
        </div>
    </div>

    <div class="md:hidden fixed w-screen h-screen inset-s-0 top-0 bg-black/30" :class="{'hidden' : !open}" @click="open = !open"></div>

    <div class="grid md:grid grid-rows-[min-content_auto_min-content] rounded bg-white shadow-md inset-e-0 top-0 h-screen md:relative z-40" :class="{'absolute' : open, 'hidden' : !open}">

        <div class="px-4 py-5 bg-sapphire-sky-900">
            <div class="flex items-center justify-between gap-6 mb-6 text-white">
                <div class="flex gap-3 items-center px-1">
                    <x-admin.system-logo class="w-10"></x-admin.system-logo>
                    <div>Systems</div>
                </div>
                <div @click="open = !open" class="md:hidden">
                    <x-icon name="x" class="cursor-pointer size-6 active:bg-white/20 rounded"></x-icon>
                </div>
            </div>
            <form>
                @csrf
                
                <div class="grid grid-cols-[auto_min-content] relative w-full">

                    <input type="text" class="focus:outline-0 py-1 px-2 w-full font-light bg-white rounded-s text-xs" placeholder="{{ __('admin.search-placeholder')}}">
                    <button class="cursor-pointer bg-sapphire-sky-500 text-white active:bg-sapphire-sky-400 rounded-e px-1 flex items-center" onclick="event.preventDefault();"><x-icon name="search" class="size-5"></x-icon></button>

                    <div class="hidden absolute bg-gray-100 shadow inset-x-0 translate-y-1 font-light top-full w-full rounded-lg text-xs p-2 flex-col gap-1">
                        <div>Test</div>
                        <div>Jakiś wynmik</div>
                    </div>

                </div>
            </form>
        </div>

        <div class="px-4 py-3 overflow-y-auto overflow-x-hidden scrollbar-none">
            <div class="flex flex-col gap-2 py-3 border-b border-t border-y-sapphire-sky-100">

                <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                    <x-icon name="monitor" class="size-5"></x-icon>
                    <span>{{ __('admin.dashboard') }}</span>
                </x-admin.nav-link>

                <x-admin.nav-link
                href="{{ route('admin.appearance') }}"
                :active="request()->routeIs('admin.appearance') || request()->routeIs('admin.appearance.menu')">
                    <x-icon name="brush" class="size-5"></x-icon>
                    <span>{{ __('admin.appearance') }}</span>
                </x-admin.nav-link>

                <x-admin.nav-link>
                    <x-icon name="sticky-note" class="size-5"></x-icon>
                    <span>{{ __('admin.pages') }}</span>
                </x-admin.nav-link>
                
            </div>
            <div class="flex flex-col gap-2 py-3 border-b border-y-sapphire-sky-100">
                <x-admin.nav-link>
                    <x-icon name="notebook-pen" class="size-5"></x-icon>
                    <span>{{ __('admin.content') }}</span>
                </x-admin.nav-link>
                <x-admin.nav-link>
                    <x-icon name="image" class="size-5"></x-icon>
                    <span>{{ __('admin.media') }}</span>
                </x-admin.nav-link>
                <x-admin.nav-link>
                    <x-icon name="message-square" class="size-5"></x-icon>
                    <span>{{ __('admin.comments') }}</span>
                </x-admin.nav-link>
                <x-admin.nav-link>
                    <x-icon name="users-round" class="size-5"></x-icon>
                    <span>{{ __('admin.users') }}</span>
                </x-admin.nav-link>
            </div>
            <div class="flex flex-col gap-2 py-3 border-b border-y-sapphire-sky-100">
                <x-admin.nav-link>
                    <x-icon name="hammer" class="size-5"></x-icon>
                    <span>{{ __('admin.tools') }}</span>
                </x-admin.nav-link>
                <x-admin.nav-link>
                    <x-icon name="message-circle-question-mark" class="size-5"></x-icon>
                    <span>{{ __('admin.help') }}</span>
                </x-admin.nav-link>
            </div>
        </div>

        <div class="bg-sapphire-sky-700 p-4 grid grid-cols-[auto_min-content] gap-2">

            <x-admin.nav-link href="{{ route('admin.dashboard') }}" theme="dark">
                <x-icon name="settings" class="size-5"></x-icon>
                <span>{{ __('admin.settings') }}</span>
            </x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.dashboard') }}" theme="dark">
                <x-icon name="log-out" class="size-5"></x-icon>
            </x-admin.nav-link>
        
        </div>

    </div>
   
</nav>