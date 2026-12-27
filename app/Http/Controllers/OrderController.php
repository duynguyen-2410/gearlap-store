<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:COD,BANK_TRANSFER',
            'note' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Giỏ hàng đang trống!');
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            $order = Order::create([
                'order_code' => 'GL-2026-' . strtoupper(Str::random(5)),
                'user_id' => Auth::id(),
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'note' => $request->note,
                'status' => 'PENDING',
                'created_at' => now(),
            ]);

            foreach ($cart as $productId => $item) {
                OrderDetail::create([
                    'order_id' => $order->order_id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'unit_price_at_time' => $item['price'],
                ]);

                Product::where('product_id', $productId)->decrement('stock_quantity', $item['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.my')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.');
        }
    }

    public function myOrders()
    {
        $orders = Order::with('orderDetails.product')
            ->where('user_id', Auth::id())
            ->orderBy('order_id', 'desc')
            ->get();

        return view('orders.my_orders', compact('orders'));
    }
}