<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $product = $request->input('product', []);
        $quantity = $request->input('quantity', 1);
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'quantity' => $quantity,
                'price' => $product['price'] ?? 0,
                'name' => $product['name'] ?? 'Product',
                'image' => $product['image'] ?? null,
            ];
        }

        session(['cart' => $cart]);
        return back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, $productId)
    {
        $quantity = max(1, (int)$request->input('quantity'));
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            if ($quantity == 0) unset($cart[$productId]);
        }

        session(['cart' => $cart]);
        return back()->with('success', 'Cart updated successfully!');
    }

    public function remove($productId)
    {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);
        return back()->with('success', 'Product removed from cart!');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared!');
    }
}
