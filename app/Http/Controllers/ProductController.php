<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);

        // 1. Search Query
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function($q) use ($search) {
                $q->where('Name', 'LIKE', "%{$search}%")
                  ->orWhere('SKU', 'LIKE', "%{$search}%")
                  ->orWhere('Description', 'LIKE', "%{$search}%")
                  ->orWhereHas('category', function($qc) use ($search) {
                      $qc->where('Name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // 2. Category Filter
        if ($request->filled('category_id') && $request->category_id > 0) {
            $catId = $request->category_id;
            // Lấy ID của danh mục hiện tại và các danh mục con (nếu có)
            $childIds = Category::where('ParentId', $catId)->pluck('Id')->toArray();
            $allCategoryIds = array_merge([$catId], $childIds);
            
            $query->whereIn('CategoryId', $allCategoryIds);
        }

        // 3. Brand Filter (Array)
        if ($request->filled('brand_ids') && is_array($request->brand_ids)) {
            $query->whereIn('BrandId', $request->brand_ids);
        }

        // 4. Advanced Specs Filter (B2B)
        if ($request->filled('has_poe') && $request->has_poe == '1') {
            $query->where('has_poe', true);
        }

        if ($request->filled('port_count')) {
            switch ($request->port_count) {
                case 'under_8':
                    $query->where('port_count', '<', 8);
                    break;
                case '8_16':
                    $query->whereBetween('port_count', [8, 16]);
                    break;
                case '24':
                    $query->where('port_count', 24);
                    break;
                case '48_plus':
                    $query->where('port_count', '>=', 48);
                    break;
            }
        }

        // 5. Price Filter
        if ($request->filled('price_range')) {
            switch ($request->price_range) {
                case 'under_10':
                    $query->where('Price', '<', 10000000);
                    break;
                case '10_20':
                    $query->whereBetween('Price', [10000000, 20000000]);
                    break;
                case '20_30':
                    $query->whereBetween('Price', [20000000, 30000000]);
                    break;
                case 'above_30':
                    $query->where('Price', '>', 30000000);
                    break;
            }
        }

        // 6. Sorting
        switch ($request->sort_by) {
            case 'price_asc':
                $query->orderBy('Price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('Price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('Name', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('Id', 'desc');
                break;
        }

        $products = $query->get();
        // Lấy danh mục cha và kèm theo danh mục con (chỉ lấy các danh mục hợp lệ, ẩn Combo id=5)
        $categories = Category::whereNull('ParentId')->where('Id', '!=', 5)->with('children')->get();
        
        // Chỉ lấy đúng 8 Hãng Sản Xuất theo yêu cầu
        $requestedBrands = ['Cisco', 'Fortinet', 'Juniper', 'HPE', 'Aruba', 'MikroTik', 'Dell EMC', 'Ubiquiti'];
        $brands = \App\Models\Brand::whereIn('Name', $requestedBrands)
                    ->orderByRaw("FIELD(Name, 'Cisco', 'Fortinet', 'Juniper', 'HPE', 'Aruba', 'MikroTik', 'Dell EMC', 'Ubiquiti')")
                    ->get();

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function details($id)
    {
        $product = Product::with(['category'])->find($id);

        if (!$product) {
            abort(404);
        }

        $relatedProducts = Product::where('CategoryId', $product->CategoryId)
            ->where('Id', '!=', $product->Id)
            ->take(4)
            ->get();

        return view('products.details', compact('product', 'relatedProducts'));
    }

    public function bestSellers()
    {
        $bestSellers = Product::with(['category'])
            ->where('IsBestSeller', true)
            ->get();

        return view('products.best_sellers', compact('bestSellers'));
    }
}
