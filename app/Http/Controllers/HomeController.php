<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Trang chủ + tìm kiếm + lọc theo danh mục / thương hiệu
    public function index(Request $request)
    {
        $categories = Category::all();
        $brands = Brand::all();

        $query = Product::with(['category', 'brand']);

        if ($request->filled('keyword')) {
            $query->where('product_name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        $products = $query->orderBy('product_id', 'desc')->paginate(8);

        return view('home', compact('products', 'categories', 'brands'));
    }

    // Trang chi tiết sản phẩm + đánh giá
    public function show($id)
    {
        $product = Product::with(['category', 'brand', 'reviews.user'])->findOrFail($id);
        return view('products.show', compact('product'));
    }
}