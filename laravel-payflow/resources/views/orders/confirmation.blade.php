@extends('layouts.app')
@section('title', 'Order Confirmed - PayFlow')

@section('styles')
<style>
    .confirm-wrapper { max-width: 600px; margin: 0 auto; text-align: center; }

    .success-icon {
        width: 80px; height: 80px; border-radius: 50%;
        background: var(--green-light); color: var(--green);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px; animation: popIn 0.4s ease;
    }
    @keyframes popIn {
        0% { transform: scale(0); opacity: 0; }
        60% { transform: scale(1.15); }
        100% { transform: scale(1); opacity: 1; }
    }

    .confirm-title { font-size: 26px; font-weight: 700; margin-bottom: 6px; color: var(--navy); }
    .confirm-sub { font-size: 14px; color: var(--muted); margin-bottom: 28px; }

    .order-detail-card {
        background: var(--surface); border: 1px solid var(--border); border-radius: 12px;
        text-align: left; overflow: hidden; margin-bottom: 24px;
    }
    .order-detail-header {
        background: var(--navy); color: #fff; padding: 18px 24px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .order-detail-header .order-num { font-size: 12px; opacity: 0.7; }
    .order-detail-header .order-id { font-weight: 700; font-size: 16px; margin-top: 2px; }

    .detail-body { padding: 20px 24px; }
    .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 14px; }
    .detail-row:last-child { border-bottom: none; }
    .detail-row .label { color: var(--muted); font-weight: 500; }
    .detail-row .value { font-weight: 600; }
    .detail-row.total-row { border-top: 2px solid var(--border); margin-top: 4px; padding-top: 14px; font-size: 18px; }
    .detail-row.total-row .value { color: var(--green); }

    .confirm-actions { display: flex; gap: 12px; justify-content: center; margin-top: 24px; }

    .email-notice {
        background: var(--blue-light); color: var(--blue); padding: 14px 20px;
        border-radius: 8px; font-size: 13px; margin-bottom: 20px;
        display: flex; align-items: center; gap: 10px; text-align: left;
    }
</style>
@endsection

@section('content')
<div class="confirm-wrapper">
    <div class="success-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
    </div>

    <h1 class="confirm-title">Payment Successful!</h1>
    <p class="confirm-sub">Your order has been confirmed and payment received.</p>

    <div class="email-notice">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg>
        A confirmation email has been sent to <strong>{{ $order->customer_email }}</strong>
    </div>

    <div class="order-detail-card">
        <div class="order-detail-header">
            <div>
                <div class="order-num">Order Number</div>
                <div class="order-id">{{ $order->order_number }}</div>
            </div>
            <span class="badge badge-paid" style="background:rgba(255,255,255,0.15);color:#fff;">Paid</span>
        </div>
        <div class="detail-body">
            <div class="detail-row">
                <span class="label">Product</span>
                <span class="value">{{ $order->product->name }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Customer</span>
                <span class="value">{{ $order->customer_name }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Email</span>
                <span class="value">{{ $order->customer_email }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Payment Method</span>
                <span class="value">PayPal</span>
            </div>
            <div class="detail-row">
                <span class="label">PayPal Transaction</span>
                <span class="value" style="font-size:12px;">{{ $order->paypal_order_id }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Date</span>
                <span class="value">{{ $order->updated_at->format('M d, Y — h:i A') }}</span>
            </div>
            <div class="detail-row total-row">
                <span class="label">Total Paid</span>
                <span class="value">${{ number_format($order->amount, 2) }} {{ $order->currency }}</span>
            </div>
        </div>
    </div>

    <div class="confirm-actions">
        <a href="{{ route('products.index') }}" class="btn btn-outline">Continue Shopping</a>
    </div>
</div>
@endsection
