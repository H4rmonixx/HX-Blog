<header x-data="{ open: false }" class="shadow-md">
    
    <div class="grid grid-cols-[auto_min-content_min-content] sm:grid-cols-[min-content_auto_min-content] gap-x-2 sm:gap-x-10 gap-y-4 sm:gap-y-0 container mx-auto px-4 sm:px-3 py-3 sm:py-1">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="order-1 flex items-center">
            <x-application-logo class="block h-14 sm:h-20" />
            <div class="font-bold ms-4 shrink-0">HX BLOG</div>
        </a>

        <!-- Navigation -->
        <x-nav class="order-4 sm:order-2 col-span-3 sm:col-span-1 flex-col items-stretch sm:flex-row sm:items-center pt-3 sm:pt-0 border-t sm:border-t-0" ::class="{ 'hidden sm:flex': ! open }"></x-nav>

        <!-- User settings -->
        <div class="order-2 sm:order-3 flex items-center">
            <x-dropdown align="right">
                <x-slot name="trigger">
                    <div class="text-gray-500 hover:text-gray-700">
                        <x-icon name="user" class="h-5 w-5 sm:h-6 sm:w-6"></x-icon>
                    </div>
                </x-slot>
                <x-slot name="content">

                    @auth

                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('auth.logout') }}
                        </x-dropdown-link>
                    </form>

                    @else

                    <x-dropdown-link :href="route('login')">
                        {{ __('auth.login') }}
                    </x-dropdown-link>

                    @endauth
                    
                </x-slot>
            </x-dropdown>
        </div>

        <!-- Hamburger -->
        <div class="order-3 sm:order-4 flex items-center ms-auto sm:hidden">
            <button @click="open = ! open" class="inline-flex items-center justify-center p-1 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                <x-icon name="menu"></x-icon>
            </button>
        </div>

    </div>

</header>