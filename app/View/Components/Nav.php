<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Menu;

class Nav extends Component
{

    public Menu $menu;

    public function __construct()
    {
        $this->menu = Menu::with('rootItems')->where('slug', 'menu_nav')->firstOrFail();
    }

    public function render(): View|Closure|string
    {
        return view('components.nav');
    }
}
