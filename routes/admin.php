<?php

use App\Http\Controllers\Admin\Appearance\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('admin.dashboard');
})->name('dashboard');

Route::get('appearance/template', function(){
    return view('admin.appearance.template');
})->name('appearance');

/* APPEARANCE MENU */
Route::get('appearance/menu/{slug?}', [MenuController::class, 'index'])->name('appearance.menu');
Route::prefix('appearance/menu/item')->group(function () {
    Route::post('/', [MenuController::class, 'storeItem'])->name('appearance.menu.item.store');
    Route::put('/{menuItem}', [MenuController::class, 'updateItem'])->name('appearance.menu.item.update');
    Route::delete('/{menuItem}', [MenuController::class, 'destroyItem'])->name('appearance.menu.item.destroy');
});