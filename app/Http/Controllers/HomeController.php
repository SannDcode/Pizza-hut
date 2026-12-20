<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {
        $categories = MenuCategory::withCount('items')
            ->orderBy('catId')
            ->get();

        $popularItems = MenuItem::with('category')
            ->where('is_popular', true)
            ->where('status', 'Available')
            ->orderBy('itemId')
            ->limit(6)
            ->get();

        return view('frontend.home', [
            'judul' => 'Pizza Hut - Pemesanan & Pengantaran',
            'categories' => $categories,
            'popularItems' => $popularItems,
        ]);
    }
}
