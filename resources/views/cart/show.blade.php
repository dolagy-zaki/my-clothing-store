@extends('layouts.app')

@section('content')
<div class="page-container">
    <h1>Your Shopping Cart</h1>

    @if (session('cart') && count(session('cart')) > 0)
        <div class="cart-layout">
            <div class="cart-items-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th colspan="2">Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th class="text-right">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php 
                                $subtotal = $details['price'] * $details['quantity']; 
                                $total += $subtotal; 
                            @endphp
                            <tr>
                                <td style="width: 100px;">
                                    <img src="{{ $details['image_url'] }}" alt="{{ $details['name'] }}" class="cart-product-image">
                                </td>
                                <td>
                                    <p class="cart-product-name">{{ $details['name'] }}</p>
                                </td>
                                <td data-th="Price">${{ number_format($details['price'], 2) }}</td>
                                <td data-th="Quantity">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="update-form">
                                        @csrf
                                        <input type="number" value="{{ $details['quantity'] }}" name="quantity" min="1" class="quantity-input">
                                        <button type="submit" class="update-btn">Update</button>
                                    </form>
                                </td>
                                <td data-th="Subtotal" class="text-right">${{ number_format($subtotal, 2) }}</td>
                                <td class="text-center">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="remove-form">
                                        @csrf
                                        <button type="submit" class="trash-btn" aria-label="Remove item">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="order-summary-wrapper">
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.show') }}" class="checkout-btn">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    @else
        <div class="cart-empty">
            <p>Your cart is currently empty.</p>
            <a href="{{ route('home') }}" class="button-primary">Continue Shopping</a>
        </div>
    @endif
</div>
@endsection
