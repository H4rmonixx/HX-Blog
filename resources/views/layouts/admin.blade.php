<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel - @stack('title')</title>
    
    @stack('scripts')
    @stack('styles')

    <!-- Scripts -->
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])

</head>
<body class="font-[Inter] text-sm" x-data="alertSystem()" x-init="init()">

    <div class="h-screen grid grid-cols-1 grid-rows-[min-content_auto] md:grid-cols-[200px_auto] md:grid-rows-1">

        <x-admin.nav></x-admin.nav>

        <div class="overflow-x-hidden overflow-y-auto">
            {{ $slot }}
        </div>

    </div>

    <div class="fixed bottom-2 right-2 md:bottom-4 md:right-4 z-50 space-y-2 pointer-events-none">

        <template x-for="alert in alerts" :key="alert.id">
            <div 
                x-show="alert.visible"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-x-full"
                x-transition:enter-end="opacity-100 transform translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform translate-x-0"
                x-transition:leave-end="opacity-0 transform translate-x-full"
                class="pointer-events-auto rounded shadow-xl p-2 md:p-5 border-l-4 bg-white"
                :class="{
                    'border-green-700 text-green-800 border': alert.type === 'success',
                    'border-red-700 text-red-800 border': alert.type === 'error',
                    'border-yellow-700 text-yellow-800 border': alert.type === 'warning',
                    'border-blue-700 text-blue-800 border': alert.type === 'info'
                }"
            >
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">

                            <i x-show="alert.type === 'success'" data-lucide="check-circle" class="w-5 h-5 mr-2 text-green-700"></i>
                            <i x-show="alert.type === 'error'" data-lucide="x-circle" class="w-5 h-5 mr-2 text-red-700"></i>
                            <i x-show="alert.type === 'warning'" data-lucide="alert-triangle" class="w-5 h-5 mr-2 text-yellow-700"></i>
                            <i x-show="alert.type === 'info'" data-lucide="info" class="w-5 h-5 mr-2 text-blue-700"></i>
                            
                            <span x-text="alert.message" class="font-medium"></span>
                        </div>
                    </div>
                    
                    <button 
                        @click="remove(alert.id)"
                        class="ml-4 text-gray-400 hover:text-gray-600 transition-colors"
                    >
                        <i data-lucide="x" class="w-4 h-4 cursor-pointer"></i>
                    </button>
                </div>
                
                <div 
                    x-show="alert.duration > 0"
                    class="mt-2 h-1 bg-gray-200 rounded-full overflow-hidden"
                >
                    <div 
                        class="h-full transition-all duration-1000 ease-linear"
                        :class="{
                            'bg-green-700': alert.type === 'success',
                            'bg-red-700': alert.type === 'error',
                            'bg-yellow-700': alert.type === 'warning',
                            'bg-blue-700': alert.type === 'info'
                        }"
                        x-bind:style="`width: 100%`"
                        x-init="
                            setTimeout(() => {
                                $el.style.transition = `width ${alert.duration}ms linear`;
                                $el.style.width = '0%';
                            }, 100)
                        "
                    ></div>
                </div>
            </div>
        </template>

    </div>

</body>
</html>