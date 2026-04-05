<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Product $product)
    {
        return view('checkout.show', compact('product'));
    }

    public function process(Request $request, Product $product)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
        ]);

        $order = Order::create([
            'order_number'   => Order::generateOrderNumber(),
            'product_id'     => $product->id,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'amount'         => $product->price,
            'currency'       => 'USD',
            'payment_status' => 'pending',
        ]);

        return redirect()->route('payment.pay', $order);
    }
}
