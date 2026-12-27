<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Kiểm tra quyền Admin hoặc Staff
    private function checkAdminOrStaff()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['ADMIN', 'STAFF'])) {
            abort(403, 'Bạn không có quyền truy cập trang quản trị.');
        }
    }

    // 1. Dashboard thống kê tổng quan
    public function dashboard()
    {
        $this->checkAdminOrStaff();

        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'PENDING')->count();
        $totalRevenue = Order::where('status', 'COMPLETED')->sum('total_amount');

        return view('admin.dashboard', compact(
            'totalProducts', 'totalOrders', 'pendingOrders', 'totalRevenue'
        ));
    }

    // 2. Danh sách sản phẩm
    public function products()
    {
        $this->checkAdminOrStaff();
        $products = Product::with(['category', 'brand'])->orderBy('product_id', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    // Form thêm sản phẩm
    public function createProduct()
    {
        $this->checkAdminOrStaff();
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    // Lưu sản phẩm mới
    public function storeProduct(Request $request)
    {
        $this->checkAdminOrStaff();

        $request->validate([
            'product_name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'image_url' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Product::create([
            'product_name' => $request->product_name,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'image_url' => $request->image_url ?? 'images/default.jpg',
            'description' => $request->description,
        ]);

        return redirect()->route('admin.products')->with('success', 'Thêm sản phẩm thành công!');
    }

    // Form sửa sản phẩm
    public function editProduct($id)
    {
        $this->checkAdminOrStaff();
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    // Cập nhật sản phẩm
    public function updateProduct(Request $request, $id)
    {
        $this->checkAdminOrStaff();
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'image_url' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product->update([
            'product_name' => $request->product_name,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'image_url' => $request->image_url ?? $product->image_url,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.products')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa sản phẩm
    public function deleteProduct($id)
    {
        $this->checkAdminOrStaff();
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success', 'Đã xóa sản phẩm.');
    }

    // 3. Danh sách đơn hàng
    public function orders()
    {
        $this->checkAdminOrStaff();
        $orders = Order::with(['user', 'orderDetails.product'])->orderBy('order_id', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Cập nhật trạng thái đơn hàng
    public function updateOrderStatus(Request $request, $id)
    {
        $this->checkAdminOrStaff();

        $request->validate([
            'status' => 'required|in:PENDING,CONFIRMED,SHIPPING,COMPLETED,CANCELLED',
        ]);

        Order::where('order_id', $id)->update(['status' => $request->status]);
        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng!');
    }
}