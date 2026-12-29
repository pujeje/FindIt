<?php

namespace App\Http\Controllers;

use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $recentItems = Item::where('status', 'active')
            ->latest('reported_at')
            ->take(3)
            ->get();

        // Hitung jumlah barang aktif per kategori buat kartu "Explore by Category"
        $categoryCounts = Item::where('status', 'active')
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('homepage', compact('recentItems', 'categoryCounts'));
    }
}