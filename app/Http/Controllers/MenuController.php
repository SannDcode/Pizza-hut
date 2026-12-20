<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $allCategories = MenuCategory::orderBy('catId')->get();

        $categoriesQuery = MenuCategory::with(['items' => function ($query) use ($search) {
            if ($search !== '') {
                $query->where(function ($sub) use ($search) {
                    $sub->where('itemName', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }
            $query->orderByDesc('is_popular')->orderBy('itemName');
        }])->orderBy('catId');

        if ($selectedCategory !== '') {
            $categoriesQuery->where('catName', $selectedCategory);
        }

        $categories = $categoriesQuery->get();

        return view('frontend.menu', [
            'judul' => 'Daftar Menu - Pizza Hut',
            'categories' => $categories,
            'allCategories' => $allCategories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
