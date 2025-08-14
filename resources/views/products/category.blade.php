@extends('layouts.app')

@section('content')
<div class="page-container">
    <h1>{{ ucfirst($categoryName ?? $category ?? $slug ?? 'Category') }} Category</h1>

    <div class="product-grid">
        @forelse($products as $product)
            <div class="product-card">
                <a href="{{ route('product.show', $product->id) }}">
                    <img
                        src="{{ $product->image_url ? asset($product->image_url) : asset('images/placeholder.png') }}"
                        alt="{{ $product->name }}"
                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}';">
                </a>
                <div class="card-content">
                    <h3>{{ $product->name }}</h3>
                    <p>${{ number_format($product->price, 2) }}</p>

                    @if(Auth::check())
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    @else
                        <button type="button" class="add-to-cart-btn"
                            onclick="Swal.fire('Login Required', 'Please log in to add items to your cart.', 'warning')">
                            Add to Cart
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <p>No products found in this category.</p>
        @endforelse
    </div>
</div>
@endsection
