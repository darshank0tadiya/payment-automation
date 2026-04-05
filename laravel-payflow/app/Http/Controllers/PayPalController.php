<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    public function pay(Order $order)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'application_context' => [
                'return_url' => route('payment.success', $order),
                'cancel_url' => route('payment.cancel', $order),
                'brand_name' => 'PayFlow',
                'user_action' => 'PAY_NOW',
            ],
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => $order->currency,
                        'value' => number_format($order->amount, 2, '.', ''),
                    ],
                    'description' => $order->product->name,
                    'reference_id' => $order->order_number,
                ],
            ],
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            $order->update([
                'paypal_order_id' => $response['id'],
            ]);

            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->route('products.index')
            ->with('error', 'Something went wrong with PayPal. Please try again.');
    }

    public function success(Request $request, Order $order)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->query('token'));

        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            $order->update([
                'payment_status'  => 'paid',
                'paypal_payer_id' => $response['payer']['payer_id'] ?? null,
                'paypal_response' => $response,
            ]);

            return redirect()->route('orders.confirmation', $order);
        }

        $order->update([
            'payment_status'  => 'failed',
            'paypal_response' => $response,
        ]);

        return redirect()->route('products.index')
            ->with('error', 'Payment failed. Please try again.');
    }

    public function cancel(Request $request, Order $order)
    {
        $order->update(['payment_status' => 'failed']);

        return redirect()->route('products.index')
            ->with('error', 'Payment was cancelled.');
    }
}
