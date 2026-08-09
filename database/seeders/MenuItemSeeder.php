<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\MenuItem;
use App\Models\Menu;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menu = Menu::where([
            'slug' => 'menu_nav',
        ])->first();

        $home = $menu->items()->create([
            'label' => 'Home',
            'visible' => true,
            'order' => 0,
        ]);

        $products = $menu->items()->create([
            'label' => 'Products',
            'visible' => true,
            'order' => 2,
        ]);

        $computers = $products->addChild([
            'label' => 'Computers',
            'visible' => true,
            'order' => 0,
        ]);
        
        $computers->addChild([
            'label' => 'PC',
            'visible' => true,
            'order' => 0,
        ]);
        
        $computers->addChild([
            'label' => 'Laptop',
            'visible' => true,
            'order' => 1,
        ]);

        $phones = $products->addChild([
            'label' => 'Phones',
            'visible' => true,
            'order' => 1,
        ]);

        $phones->addChild([
            'label' => 'Apple',
            'visible' => true,
            'order' => 0,
        ]);
        
        $phones->addChild([
            'label' => 'Samsung',
            'visible' => true,
            'order' => 1,
        ]);

    }
}