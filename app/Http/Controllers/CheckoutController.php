<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        }
        return view('checkout.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|in:cash,card,online',
            'email' => 'nullable|email'
        ]);

        // Save order here (optional)
        // Order::create($request->all() + ['total' => $this->getTotal()]);

        session()->forget('cart');
        return redirect()->route('checkout.index')->with('success', 'Order completed successfully!');
    }
}
