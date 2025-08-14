@extends('layouts.app')

@section('content')
<div class="page-container">
    <h1>Checkout</h1>

    @if(session('message'))
        <div class="flash-message">{{ session('message') }}</div>
    @endif

    <div class="cart-layout">
        <form class="form-wrapper" action="{{ route('checkout.store') }}" method="POST" style="margin:0">
            @csrf

            <h2 style="margin-bottom:10px;">Contact</h2>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" required>
                @error('phone') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <h2 style="margin:20px 0 10px;">Shipping address</h2>
            <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div>
                    <label for="first_name">First name</label>
                    <input id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="last_name">Last name</label>
                    <input id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                    @error('last_name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input id="address" name="address" value="{{ old('address') }}" required>
                @error('address') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;">
                <div>
                    <label for="city">City</label>
                    <input id="city" name="city" value="{{ old('city') }}" required>
                    @error('city') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="state">State/Province</label>
                    <input id="state" name="state" value="{{ old('state') }}">
                    @error('state') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="postal_code">Postal Code</label>
                    <input id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required>
                    @error('postal_code') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="country">Country</label>
                <input id="country" name="country" value="{{ old('country', 'Egypt') }}" required>
                @error('country') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <button class="checkout-btn" type="submit">Place order</button>
        </form>

        <aside class="order-summary">
            <h3>Order Summary</h3>

            @foreach($cart as $id => $item)
                <div class="summary-row">
                    <div>
                        <div class="cart-product-name">{{ $item['name'] }}</div>
                        <div style="color:#666">Qty: {{ $item['quantity'] }}</div>
                    </div>
                    <div class="text-right">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                </div>
            @endforeach

            <div class="summary-row">
                <span>Subtotal</span>
                <span class="text-right">${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span class="text-right">{{ $shipping == 0 ? 'Free' : '$'.number_format($shipping, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Tax</span>
                <span class="text-right">${{ number_format($tax, 2) }}</span>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span class="text-right">${{ number_format($total, 2) }}</span>
            </div>
        </aside>
    </div>
</div>
@endsection
