<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        // Get dashboard statistics from database
        $stats = [
            'total_orders' => 0, // TODO: Implement when orders table is ready
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'total_promos' => Promo::count(),
            'active_promos' => Promo::where('is_active', true)->count(),
            'total_revenue' => 0, // TODO: Implement when orders table is ready
        ];

        // Get recent products
        $recentProducts = Product::latest()->take(5)->get();

        // Get recent promos
        $recentPromos = Promo::latest()->take(5)->get();

        // Get recent orders (placeholder data)
        $recentOrders = [];

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentPromos', 'recentOrders'));
    }

    /**
     * Show admin profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }
}
