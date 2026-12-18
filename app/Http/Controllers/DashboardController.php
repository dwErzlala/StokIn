<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $stokTersedia = Item::tersedia()->count();
        $persenTersedia = $totalItems > 0 ? round($stokTersedia / $totalItems * 100) : 0;
        $stokMenipis = Item::whereColumn('stok', '<=', 'stok_minimum')->count(); // menipis + habis
        $totalCategories = Category::count();

        $recentActivities = Item::latest('updated_at')->take(5)->get();

        $lowStockItems = Item::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'stokTersedia',
            'persenTersedia',
            'stokMenipis',
            'totalCategories',
            'recentActivities',
            'lowStockItems'
        ));
    }
}