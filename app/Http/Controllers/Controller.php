<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Contracts\View\View;

abstract class Controller
{
    protected function renderPublic(string $view, array $data = []): View
    {
        $menus = Menu::query()
            ->with([
                'page',
                'children' => fn ($query) => $query->active()->ordered()->with('page'),
            ])
            ->active()
            ->root()
            ->ordered()
            ->get();

        return view($view, array_merge([
            'siteName' => 'DPMPTSP Kabupaten Kediri',
            'mainMenus' => $menus,
        ], $data));
    }
}
