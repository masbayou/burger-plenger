<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Product;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get categories for navigation dropdown
        $categories = Product::where('status', 'available')
            ->orderBy('category')
            ->get()
            ->groupBy('category');

        return view('promos', compact('promos', 'categories'));
    }
}
