@extends('layouts.app')
@section('title', 'Checkout - ' . $product->name)

@section('styles')
<style>
    .checkout-grid { display: grid; grid-template-columns: 1fr 400px; gap: 28px; align-items: start; }

    .order-summary { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 24px; position: sticky; top: 20px; }
    .order-summary h3 { font-size: 16px; font-weight: 700; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
    .summary-product { display: flex; gap: 14px; margin-bottom: 16px; }
    .summary-thumb { width: 64px; height: 64px; background: linear-gradient(135deg, var(--blue-light), var(--purple-light)); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .summary-info .name { font-weight: 600; font-size: 14px; margin-bottom: 4px; }
    .summary-info .desc { font-size: 12px; color: var(--muted); }
    .summary-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13px; }
    .summary-row.total { border-top: 2px solid var(--border); margin-top: 8px; padding-top: 14px; font-size: 16px; font-weight: 700; }
    .paypal-mark { display: flex; align-items: center; gap: 8px; padding: 12px; background: #fff8e1; border-radius: 8px; margin-top: 16px; font-size: 12px; color: #003087; }

    .checkout-form { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 28px; }
    .checkout-form h2 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
    .checkout-form .subtitle { color: var(--muted); font-size: 13px; margin-bottom: 24px; }

    .step-indicator { display: flex; gap: 0; margin-bottom: 28px; }
    .step { flex: 1; text-align: center; padding: 10px; font-size: 12px; font-weight: 600; color: var(--muted); position: relative; }
    .step::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: var(--border); border-radius: 2px; }
    .step.active { color: var(--blue); }
    .step.active::after { background: var(--blue); }
    .step.done { color: var(--green); }
    .step.done::after { background: var(--green); }

    @media(max-width:768px) {
        .checkout-grid { grid-template-columns: 1fr; }
        .order-summary { order: -1; }
    }
</style>
@endsection

@section('content')
<div class="checkout-grid">
    <div class="checkout-form">
        <div class="step-indicator">
            <div class="step active">1. Your Details</div>
            <div class="step">2. PayPal Payment</div>
            <div class="step">3. Confirmation</div>
        </div>

        <h2>Checkout</h2>
        <p class="subtitle">Enter your details to proceed with PayPal payment</p>

        @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('checkout.process', $product) }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="john@example.com" required>
            </div>

            <button type="submit" class="btn btn-paypal" style="width:100%;padding:14px;font-size:16px;margin-top:8px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106z"/></svg>
                Pay with PayPal — ${{ number_format($product->price, 2) }}
            </button>
        </form>
    </div>

    <div class="order-summary">
        <h3>Order Summary</h3>
        <div class="summary-product">
            <div class="summary-thumb">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                </svg>
            </div>
            <div class="summary-info">
                <div class="name">{{ $product->name }}</div>
                <div class="desc">{{ Str::limit($product->description, 60) }}</div>
            </div>
        </div>
        <div class="summary-row">
            <span>Subtotal</span>
            <span>${{ number_format($product->price, 2) }}</span>
        </div>
        <div class="summary-row">
            <span>Tax</span>
            <span>$0.00</span>
        </div>
        <div class="summary-row total">
            <span>Total</span>
            <span>${{ number_format($product->price, 2) }}</span>
        </div>
        <div class="paypal-mark">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Secured by PayPal. Your payment info is never stored on our servers.
        </div>
    </div>
</div>
@endsection
