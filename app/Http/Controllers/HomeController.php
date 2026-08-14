<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('Id', '!=', 5)->get();
        $combos = Product::where('CategoryId', 5)->get();

        $featuredNetworkDevices = Product::whereIn('CategoryId', [22, 23, 24, 25, 26, 27])->take(4)->get();
        $featuredInfraMaterials = Product::whereIn('CategoryId', [28, 29, 30, 31])->take(4)->get();
        $featuredOfficeEq = Product::whereIn('CategoryId', [32, 33, 34, 35, 36, 37, 38])->take(4)->get();

        $saleProducts = Product::where('IsSale', true)
            ->where('CategoryId', '!=', 5)
            ->take(8)
            ->get();

        $bestSellers = Product::where('IsBestSeller', true)
            ->where('CategoryId', '!=', 5)
            ->orderBy('Id', 'desc')
            ->take(12)
            ->get();

        $articles = Article::take(3)->get();

        return view('home', compact('categories', 'combos', 'featuredNetworkDevices', 'featuredInfraMaterials', 'featuredOfficeEq', 'saleProducts', 'bestSellers', 'articles'));
    }

    public function about()
    {
        return view('about');
    }
}
