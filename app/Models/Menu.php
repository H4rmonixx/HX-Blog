<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug'])]
class Menu extends Model
{
    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)
        ->orderBy('order');
    }
    public function rootItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)
        ->whereNull('menu_item_id')
        ->orderBy('order');
    }
}
