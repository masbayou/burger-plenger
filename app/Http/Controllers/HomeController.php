<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the home page with navigation dropdown data
     */
    public function index()
    {
        // Get all available products grouped by category
        $productsByCategory = Product::where('status', 'available')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Get best seller products grouped by category
        $bestSellersByCategory = Product::where('status', 'available')
            ->where('is_bestseller', true)
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Get active promos
        $promos = Promo::active()
            ->ordered()
            ->get()
            ->filter(function ($promo) {
                return $promo->isValid();
            });

        return view('burger', compact('productsByCategory', 'bestSellersByCategory', 'promos'));
    }

    /**
     * Show best seller products
     */
    public function showBestSeller()
    {
        // Get all best seller products
        $bestSellers = Product::where('status', 'available')
            ->where('is_bestseller', true)
            ->orderBy('name')
            ->get();

        // Get products for dropdown menu
        $productsByCategory = Product::where('status', 'available')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Get best seller products grouped by category
        $bestSellersByCategory = Product::where('status', 'available')
            ->where('is_bestseller', true)
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Get active promos
        $promos = Promo::active()
            ->ordered()
            ->get()
            ->filter(function ($promo) {
                return $promo->isValid();
            });

        return view('bestseller', compact('bestSellers', 'productsByCategory', 'bestSellersByCategory', 'promos'));
    }

    /**
     * Show products by category
     */
    public function showCategory($category)
    {
        // Get all products in the category
        $products = Product::where('status', 'available')
            ->where('category', $category)
            ->orderBy('name')
            ->get();

        // Get products for dropdown menu
        $productsByCategory = Product::where('status', 'available')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Get best seller products grouped by category
        $bestSellersByCategory = Product::where('status', 'available')
            ->where('is_bestseller', true)
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Get active promos
        $promos = Promo::active()
            ->ordered()
            ->get()
            ->filter(function ($promo) {
                return $promo->isValid();
            });

        return view('category', compact('products', 'category', 'productsByCategory', 'bestSellersByCategory', 'promos'));
    }
}
