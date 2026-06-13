<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Midtrans\Snap;
use Midtrans\Config;

class OrderController extends Controller
{
    public function checkout($id)
    {
        $product = Product::findOrFail($id);

        return view('checkout', compact('product'));
    }

    public function store(Request $request)
{
    Config::$serverKey = config('midtrans.server_key');
    Config::$isProduction = false;
    Config::$isSanitized = true;
    Config::$is3ds = true;

    // ambil cart dari session
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Cart kosong');
    }

    // hitung total
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // buat order
    $order = Order::create([
        'customer_name' => $request->customer_name,
        'phone' => $request->phone,
        'address' => $request->address,
        'total_price' => $request->total_price,
        'status' => 'pending'
    ]);

    // masukkan semua item cart ke order_items
    foreach ($cart as $productId => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $productId,
            'qty' => $item['quantity'],
            'price' => $item['price']
        ]);
    }

    // Midtrans
    $midtransOrderId = 'ORDER-' . $order->id . '-' . time();

    $params = [
    'transaction_details' => [
        'order_id' => $midtransOrderId,
        'gross_amount' => (int) $order->total_price,
    ],
    'customer_details' => [
        'first_name' => $order->customer_name,
        'phone' => $order->phone,
    ],
    'callbacks' => [
        'finish' => url('/'),
    ],
];

    $snapToken = Snap::getSnapToken($params);

    // kosongkan cart setelah checkout
    session()->forget('cart');

    return view('payment', compact('snapToken', 'order'));
    }
}