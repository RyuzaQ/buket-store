<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
class OrderController extends Controller
{
    public function index()
    {
        // Ensure latest() receives the column name to avoid missing-argument errors
        $orders = Order::latest('created_at')->get();

        return view('admin.orders.index', compact('orders'));
    }
}
