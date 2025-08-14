<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Add a product to the cart.
     */
    public function add(Request $request, Product $product)
    {
        // Get the current cart from the session, or initialize an empty array
        $cart = session()->get('cart', []);

        // Check if the product is already in the cart
        if(isset($cart[$product->id])) {
            // If yes, increment the quantity
            $cart[$product->id]['quantity']++;
        } else {
            // If no, add it to the cart with quantity 1
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image_url" => $product->image_url
            ];
        }

        // Store the updated cart back into the session
        session()->put('cart', $cart);

        // Redirect back to the previous page with a success message
        return redirect()->back()->with('message', 'Product added to cart successfully!');
    }

    /**
     * Display the shopping cart.
     */
    public function show()
    {
        // Get the cart from the session
        $cart = session()->get('cart', []);

        // Return the cart view and pass the cart data
        return view('cart.show', ['cart' => $cart]);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove($productId)
    {
        $cart = session()->get('cart', []);

        // Check if the product exists in the cart and remove it
        if(isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('message', 'Product removed from cart successfully!');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, $productId)
    {
        $cart = session()->get('cart', []);

        // Validate that quantity is a positive number
        $request->validate(['quantity' => 'required|integer|min:1']);

        // Check if the item exists and update its quantity
        if(isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('message', 'Cart updated successfully!');
    }
}
