<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category', 'images')->latest()->paginate(12);
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();

        return view('home', compact('categories', 'products', 'banners'));
    }

    // صفحات ثابت (Static Pages)
    public function howToOrder()
    {
        return view('pages.how-to-order');
    }

    public function shipping()
    {
        return view('pages.shipping');
    }

    public function returns()
    {
        return view('pages.returns');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function about()
    {
        return view('pages.about');
    }
}
