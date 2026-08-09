<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['menu_id', 'menu_item_id', 'label', 'visible', 'order'])]
class MenuItem extends Model
{   
    protected $with = ['children'];

    /*
    MENU
    */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    /*
    MENU ELEMENT - PARENT
    */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
    public function hasParent(): bool
    {
        return !is_null($this->menu_item_id);
    }

    /*
    MENU ELEMENT - CHILDREN
    */
    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'menu_item_id')
        ->orderBy('order');
    }
    public function addChild(array $attributes): MenuItem
    {
        $attributes['menu_id'] = $this->menu_id;
        return $this->children()->create($attributes);
    }
    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    /*
    MENU ELEMENT - LINKABLE TARGET
    */
    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }

}
