<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirmation(Order $order)
    {
        $order->load('product');

        if ($order->payment_status !== 'paid') {
            return redirect()->route('products.index')
                ->with('error', 'This order has not been paid.');
        }

        return view('orders.confirmation', compact('order'));
    }
}
