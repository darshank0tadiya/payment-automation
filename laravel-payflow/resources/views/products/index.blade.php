@extends('layouts.app')
@section('title', 'Products - PayFlow')

@section('styles')
<style>
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 24px; font-weight: 700; margin-bottom: 4px; }
    .page-header p { color: var(--muted); font-size: 14px; }

    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }

    .product-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; transition: all 0.2s; }
    .product-card:hover { border-color: var(--blue); box-shadow: 0 4px 20px rgba(37, 99, 235, 0.1); transform: translateY(-2px); }

    .product-image { height: 200px; background: linear-gradient(135deg, var(--blue-light), var(--purple-light)); display: flex; align-items: center; justify-content: center; }
    .product-image .icon { font-size: 48px; opacity: 0.6; }

    .product-body { padding: 20px; }
    .product-name { font-size: 18px; font-weight: 700; margin-bottom: 6px; color: var(--navy); }
    .product-desc { font-size: 13px; color: var(--muted); line-height: 1.5; margin-bottom: 16px; min-height: 40px; }

    .product-footer { display: flex; align-items: center; justify-content: space-between; }
    .product-price { font-size: 22px; font-weight: 700; color: var(--blue); }
    .product-price small { font-size: 13px; color: var(--muted); font-weight: 400; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Choose a Product</h1>
    <p>Select a product to purchase and pay securely via PayPal</p>
</div>

<div class="products-grid">
    @forelse($products as $product)
        <div class="product-card">
            <div class="product-image">
                <div class="icon">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-height:180px;max-width:100%;object-fit:cover;">
                    @else
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <path d="M9 14l2-2 4 4"/>
                            <circle cx="9.5" cy="8.5" r="1.5"/>
                        </svg>
                    @endif
                </div>
            </div>
            <div class="product-body">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-desc">{{ $product->description }}</div>
                <div class="product-footer">
                    <div class="product-price">${{ number_format($product->price, 2) }}</div>
                    <a href="{{ route('checkout.show', $product) }}" class="btn btn-primary">Buy Now</a>
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px 20px;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" style="margin-bottom:12px;">
                <circle cx="12" cy="12" r="10"/><path d="M8 12h8"/></svg>
            <p style="color:var(--muted);font-size:15px;">No products available yet.<br>Run the seeder to add sample products.</p>
        </div>
    @endforelse
</div>
@endsection
