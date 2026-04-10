<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'menuCount' => Menu::count(),
            'pageCount' => Page::count(),
            'draftNewsCount' => News::where('status', 'draft')->count(),
            'publishedNewsCount' => News::where('status', 'published')->count(),
            'recentNews' => News::latest('updated_at')->take(5)->get(),
        ]);
    }
}
