@extends('layouts.app')

@section('content')
<div class="page-container">
    <section class="hero-section">
        <div class="hero-content">
            <h1>Welcome to AURA</h1>
            <p>Discover our exclusive collection for men and women</p>
        </div>
    </section>

    <section class="category-showcase">
        <a href="{{ route('product.category', 'women') }}" class="category-card women">
            <div class="card-content">
                <h2>Women</h2>
                <span>Shop Now</span>
            </div>
        </a>

        <a href="{{ route('product.category', 'men') }}" class="category-card men">
            <div class="card-content">
                <h2>Men</h2>
                <span>Shop Now</span>
            </div>
        </a>
    </section>

    <h2 class="section-title">Our Latest Products</h2>

    <section class="product-grid">
        @foreach($products as $product)
            <div class="product-card">
                <a href="{{ route('product.show', $product->id) }}">
                    <img
                        src="{{ $product->image_url ? asset($product->image_url) : asset('images/placeholder.png') }}"
                        alt="{{ $product->name }}"
                        loading="lazy"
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
        @endforeach
    </section>
</div>
@endsection
