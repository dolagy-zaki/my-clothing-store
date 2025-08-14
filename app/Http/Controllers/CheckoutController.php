<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.show')->with('message', 'Your cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $shipping = $subtotal >= 100 ? 0 : 10;
        $tax      = round($subtotal * 0.14, 2);
        $total    = $subtotal + $shipping + $tax;

        return view('checkout', compact('cart', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function store(CheckoutRequest $request)
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.show')->with('message', 'Your cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $shipping = $subtotal >= 100 ? 0 : 10;
        $tax      = round($subtotal * 0.14, 2);
        $total    = $subtotal + $shipping + $tax;

        $request->session()->forget('cart');

        return redirect()->route('home')->with('message', 'Order placed successfully!');
    }
}
