@push('title')
{{ __('admin.menu') }}
@endpush

<x-admin-layout>
    <x-admin.appearance.tabs></x-admin.appearance.tabs>

    <div class="p-3 md:p-6" x-data="menuManager()" x-init="init()">
            
        <h1 class="text-2xl mb-4 font-bold">Konfigurator węzłów menu:</h1>

        <h2>Wybrany węzeł:</h2>
        <div class="flex items-center gap-1 mb-6 ">

            @if ($selectedMenu != null)

                <select x-data @change="window.location.href = $event.target.value" class="p-1 rounded border border-gray-300 cursor-pointer flex-1">

                    @foreach ($menus as $menu)
                        <option 
                            value="{{ route('admin.appearance.menu', $menu->slug) }}"
                            @selected($selectedMenu?->id === $menu->id)
                        >
                            {{ $menu->slug }}
                        </option>
                    @endforeach

                </select>

            @else

                <div class="p-1 rounded border border-gray-300 bg-yellow-300 cursor-pointer flex-1">
                    Brak menu
                </div>

            @endif

            <button class="p-1 bg-green-700 hover:bg-green-800 active:bg-green-900 text-white rounded  cursor-pointer">
                <x-icon name="plus" class="size-5"></x-icon>
            </button>

            <button class="p-1 text-white rounded bg-red-700 hover:bg-red-800 active:bg-red-900 cursor-pointer">
                <x-icon name="trash-2" class="size-5"></x-icon>
            </button>
            
        </div>

        <div class="flex gap-1 items-center mb-2">
            <button class="py-1 px-2 flex items-center gap-1 bg-blue-500 text-white rounded hover:bg-blue-600 active:bg-blue-700 cursor-pointer" @click="openItemModal()">
                <x-icon name="plus" class="size-5"></x-icon>
                <div>{{ __('admin.add') }}</div>
            </button>
        </div>
        

        @if ($selectedMenu->rootItems->count() > 0)

            <div class="p-3 border border-gray-400 bg-sapphire-sky-50 border-dashed rounded">

                <ul class="space-y-1">

                    @foreach ($selectedMenu->rootItems as $item)
                        <x-admin.appearance.menu-tree-link :item="$item"></x-admin.appearance.menu-tree-link> 
                    @endforeach

                </ul>

            </div>

        @else

            <div class="p-3 flex items-center justify-center text-gray-600 bg-amber-100 rounded gap-2">
                <x-icon name="circle-alert" class="text-red-600 size-5"></x-icon>
                <div>Węzeł jest pusty.</div>
            </div>

        @endif

        <!-- Item Modal -->
        <div 
            x-show="modalOpened.item" 
            x-transition 
            class="fixed inset-0 z-50 flex items-center justify-center"
        >
            <div class="fixed inset-0 bg-black/20" @click="closeModal()"></div>
            
            <div class="bg-white rounded-lg max-w-md w-full relative z-10 shadow-xl">

                <h3 class="text-lg p-4 bg-sapphire-sky-900 text-white rounded-t flex items-center gap-3">
                    <x-icon name="form" class="size-7"></x-icon>
                    <span x-text="modalTitle"></span>
                </h3>

                <form @submit.prevent="saveItem()" class="p-4">
                    
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Etykieta</label>
                        <input 
                            type="text" 
                            x-model="form.label" 
                            class="w-full border rounded p-1"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Widoczność</label>
                        <select x-model="form.visible" class="w-full border rounded p-1">
                            <option value="1">Widoczny</option>
                            <option value="0">Ukryty</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rodzic (opcjonalnie)</label>
                        <select x-model="form.menu_item_id" class="w-full border rounded p-1">
                            <option value="">Brak (element główny)</option>
                            <template x-for="item in menuItems" :key="item.id">
                                <option :value="item.id" x-text="item.label"></option>
                            </template>
                        </select>
                    </div>

                    <div class="mb-3 text-red-500 p-2 bg-amber-100 rounded flex items-center gap-3" x-show="modalMessage">
                        <x-icon name="triangle-alert" class="size-5"></x-icon>
                        <div x-text="modalMessage"></div>
                    </div>

                    <div class="flex justify-end space-x-2 pt-2">
                        <button 
                            type="button" 
                            @click="closeModal()" 
                            class="px-4 py-2 text-gray-600 border rounded hover:bg-gray-100 cursor-pointer"
                        >
                            {{ __('admin.cancel') }}
                        </button>
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 cursor-pointer"
                        >
                            {{ __('admin.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Item Delete Modal -->
        <div 
            x-show="modalOpened.itemDelete" 
            x-transition 
            class="fixed inset-0 z-50 flex items-center justify-center"
        >
            <div class="fixed inset-0 bg-black/20" @click="closeModal()"></div>
            
            <div class="bg-white rounded-lg max-w-lg w-full relative z-10 shadow-xl">

                <h3 class="text-lg font-semibold p-2 bg-sapphire-sky-900 text-white rounded-t flex items-center gap-1">
                    <x-icon name="shield" class="size-8"></x-icon>
                    <span x-text="modalTitle"></span>
                </h3>
                <form @submit.prevent="deleteItem()" class="p-3">

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Etykieta</label>
                        <input 
                            type="text" 
                            x-model="form.label" 
                            class="w-full rounded border p-1 bg-gray-100"
                            readonly
                        >
                    </div>

                    <div class="mb-4 text-red-500 p-2 bg-amber-100 rounded flex items-center gap-3" x-show="modalMessage">
                        <x-icon name="triangle-alert" class="size-5"></x-icon>
                        <div x-text="modalMessage"></div>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <button 
                            type="button" 
                            @click="closeModal()" 
                            class="px-4 py-2 text-gray-600 border rounded hover:bg-gray-100 cursor-pointer"
                        >
                            {{ __('admin.cancel') }}
                        </button>
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-red-700 text-white rounded hover:bg-red-800 active:bg-red-900 cursor-pointer"
                        >
                            {{ __('admin.delete') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('menuManager', () => ({
            modalOpened: {
                item: false,
                itemDelete: false,
                menu: false,
                menuDelete: false,
            },
            form: {
                id: null,
                label: null,
                visible: 1,
                menu_item_id: null,
                menu_id: null,
                order: 1,
            },
            modalTitle: null,
            modalMessage: null,
            menuItems: null,
            
            init() {
                this.form.menu_id = this.getMenuId();
                this.menuItems = this.getMenuItems();
            },
            
            openItemModal(id=null) {

                this.modalItemMessage = null;

                if(id){
                    
                    const foundItem = this.menuItems.find(item => item.id === id);
                    if (!foundItem) return;

                    this.modalTitle = "{{ __('admin.edit-menu-element') }}";

                    this.form.id = foundItem.id;
                    this.form.label = foundItem.label;
                    this.form.visible = foundItem.visible;
                    this.form.menu_item_id = foundItem.menu_item_id;
                    this.form.order = foundItem.order;

                } else{

                    this.modalTitle = "{{ __('admin.add-menu-element') }}";

                    this.form.id = null;
                    this.form.label = '';
                    this.form.visible = 1;
                    this.form.menu_item_id = null;
                    this.form.order = 1;

                }
                
                this.modalOpened.item = true;
            },

            openItemDeleteModal(id){
                
                const foundItem = this.menuItems.find(item => item.id === id);
                if (!foundItem) return;

                this.modalTitle = "{{ __('admin.confirmation') }}";
                
                this.form.id = id;3
                this.form.label = foundItem.label;

                this.modalOpened.itemDelete = true;
            },

            reorderItem(id, velocity) {

                const foundItem = this.menuItems.find(item => item.id === id);
                if (!foundItem) return;
                
                const parallelItems = this.menuItems.filter(item => item.menu_item_id == foundItem.menu_item_id);

                const newOrder = foundItem.order + velocity;
                if (newOrder < 1 || newOrder > parallelItems.length) {
                    window.showAlert('error', "{{ __('admin.action-forbidden') }}");
                    return;
                }
                
                this.form.id = foundItem.id;
                this.form.label = foundItem.label;
                this.form.visible = foundItem.visible;
                this.form.menu_item_id = foundItem.menu_item_id;
                this.form.order = newOrder;
                
                this.saveItem();
            },
            
            closeModal() {
                this.modalOpened.item = false;
                this.modalOpened.itemDelete = false;
            },
            
            getMenuId() {
                @if($selectedMenu)
                    return {{ $selectedMenu->id }};
                @else
                    return null;
                @endif
            },
            
            getMenuItems() {

                @php

                $menuItemsJson = $selectedMenu ? $selectedMenu->items->map(function($item) {
                    return [
                        'id' => $item->id,
                        'label' => $item->label,
                        'visible' => $item->visible,
                        'menu_item_id' => $item->menu_item_id,
                        'order' => $item->order,
                    ];
                })->toArray() : [];

                @endphp

                @if($selectedMenu)
                    return @json($menuItemsJson);
                @else
                    return [];
                @endif

            },
            
            async saveItem() {

                if (!this.form.menu_id) {
                    return;
                }

                let url = this.form.id
                ? "{{ route('admin.appearance.menu.item.update', ':id') }}"
                : "{{ route('admin.appearance.menu.item.store') }}";
                
                try {
                    url = this.form.id
                        ? url.replace(':id', this.form.id)
                        : url;
                    
                    const method = this.form.id  ? 'PUT' : 'POST';
                    
                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(this.form)
                    });
                    
                    if (response.ok) {
                        this.closeModal();
                        window.location.reload();
                    } else {
                        const data = await response.json();
                        
                        alert(data.message || 'Wystąpił błąd podczas zapisu');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Błąd zapisu', 'warning');
                }

            },

            async deleteItem() {

                if (!this.form.id) {
                    return;
                }

                const deleteUrl = "{{ route('admin.appearance.menu.item.destroy', ':id') }}";
                
                try {
                    const response = await fetch(deleteUrl.replace(':id', this.form.id), {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        window.location.reload();
                    } else {
                        const data = await response.json();
                        alert(data.message || 'Wystąpił błąd podczas usuwania');
                    }
                } catch (error) {
                    console.error('Błąd:', error);
                    alert('Wystąpił błąd podczas usuwania');
                }
            },

        }));
    });
    </script>

</x-admin-layout>