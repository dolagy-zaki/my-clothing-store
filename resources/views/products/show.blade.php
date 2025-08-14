@extends('layouts.app')

@section('content')
<div class="page-container">
    <div class="product-detail-container">
        <div class="product-detail-image">
            <img
                src="{{ $product->image_url ? asset($product->image_url) : asset('images/placeholder.png') }}"
                alt="{{ $product->name }}"
                loading="lazy"
                referrerpolicy="no-referrer"
                onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}';"
            >
        </div>

        <div class="product-detail-info">
            <h1>{{ $product->name ?? 'Unnamed Product' }}</h1>
            <p class="price">${{ number_format($product->price, 2) }}</p>
            <p class="description">{{ $product->description ?? 'No description available.' }}</p>
            <p><strong>Category:</strong> {{ ucfirst($product->category ?? 'Uncategorized') }}</p>
            <p><strong>In Stock:</strong> {{ $product->stock ?? 0 }}</p>

            @if(Auth::check())
                <form action="{{ route('cart.add', $product->id) }}" method="POST" @if($product->stock <= 0) disabled @endif>
                    @csrf
                    <button type="submit" class="add-to-cart-btn" @if($product->stock <= 0) disabled @endif>
                        Add to Cart
                    </button>
                </form>
            @else
                <button type="button" class="add-to-cart-btn"
                    @if($product->stock <= 0) disabled @endif
                    onclick="Swal.fire('Login Required', 'Please log in to add items to your cart.', 'warning')">
                    Add to Cart
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
