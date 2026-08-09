<?php

namespace App\Http\Controllers\Admin\Appearance;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{

    public function index(?string $slug = null)
    {
        $menus = Menu::with('rootItems')->get();

        $selectedMenu = $slug
            ? $menus->firstWhere('slug', $slug)
            : $menus->first();

        return view('admin.appearance.menu', compact('menus', 'selectedMenu'));
    }

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'label' => 'required|string|max:255',
            'visible' => 'boolean',
            'menu_item_id' => 'nullable|exists:menu_items,id',
            'order' => 'integer',
        ]);

        $maxOrder = MenuItem::where('menu_id', $validated['menu_id'])
            ->where('menu_item_id', $validated['menu_item_id'] ?? null)
            ->max('order');

        $validated['order'] = ($maxOrder ?? 0) + 1;

        $menuItem = MenuItem::create([
            'menu_id' => $validated['menu_id'],
            'menu_item_id' => $validated['menu_item_id'] ?? null,
            'label' => $validated['label'],
            'visible' => $validated['visible'] ?? true,
            'order' => $validated['order'],
        ]);

        return response()->json([
            'message' => 'MenuItem stored',
            'item' => $menuItem
        ], 201);
    }

    public function updateItem(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'visible' => 'required|boolean',
            'menu_item_id' => 'nullable|exists:menu_items,id',
            'order' => 'integer',
        ]);

        $parentChanged = $menuItem->menu_item_id != $validated['menu_item_id'];

        DB::transaction(function () use ($menuItem, $validated, $parentChanged, $request) {
            
            if ($parentChanged) {

                // Reorder in old localization
                $oldOrder = $menuItem->order;
                $oldParentId = $menuItem->menu_item_id;

                MenuItem::where('menu_id', $request->menu_id)
                    ->where('menu_item_id', $oldParentId)
                    ->where('order', '>', $oldOrder)
                    ->decrement('order');

                // New order in different localization
                $maxOrder = MenuItem::where('menu_id', $request->menu_id)
                    ->where('menu_item_id', $validated['menu_item_id'])
                    ->max('order');
                $validated['order'] = ($maxOrder ?? 0) + 1;

            }

            // Orders changed with no parents change
            if (!$parentChanged && $validated['order'] != $menuItem->order) {

                $maxOrder = MenuItem::where('menu_id', $request->menu_id)
                    ->where('menu_item_id', $validated['menu_item_id'])
                    ->max('order');

                $oldOrder = $menuItem->order;
                $newOrder = $validated['order'];

                if($newOrder > $maxOrder){
                    $newOrder = $maxOrder;
                    $validated['order'] = $newOrder;
                }
                
                if ($newOrder > $oldOrder) {

                    MenuItem::where('menu_id', $request->menu_id)
                        ->where('menu_item_id', $validated['menu_item_id'])
                        ->where('order', '>', $oldOrder)
                        ->where('order', '<=', $newOrder)
                        ->decrement('order');

                } elseif ($newOrder < $oldOrder) {

                    MenuItem::where('menu_id', $request->menu_id)
                        ->where('menu_item_id', $validated['menu_item_id'])
                        ->where('order', '>=', $newOrder)
                        ->where('order', '<', $oldOrder)
                        ->increment('order');

                }

            }

            $menuItem->update([
                'label' => $validated['label'],
                'visible' => $validated['visible'] ?? true,
                'menu_item_id' => $validated['menu_item_id'] ?? null,
                'order' => $validated['order'] ?? 1,
            ]);

        });

        return response()->json([
            'message' => 'MenuItem Updated',
            'item' => $menuItem->fresh()
        ]);
    }

    public function destroyItem(MenuItem $menuItem)
    {
        $menuItem->children()->delete();
        $menuItem->delete();

        return response()->json([
            'message' => 'MenuItem deleted'
        ]);
    }

}