<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(\App\Models\Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->primaryImage->path,
                "slug" => $product->slug
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', __('messages.added_to_cart', ['default' => 'Product added to cart successfully!']));
    }

    public function update(Request $request, \App\Models\Product $product)
    {
        $cart = session()->get('cart');
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', __('messages.cart_updated', ['default' => 'Cart updated successfully']));
    }

    public function remove(\App\Models\Product $product)
    {
        $cart = session()->get('cart');
        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', __('messages.product_removed', ['default' => 'Product removed successfully']));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Store last order for invoice
        session()->put('last_order', [
            'items' => $cart,
            'total' => $total,
            'date' => now()->format('d/m/Y'),
            'id' => strtoupper(uniqid('FT-')),
            'customer_name' => auth()->user() ? auth()->user()->name : 'Guest Customer',
            'customer_email' => auth()->user() ? auth()->user()->email : 'N/A'
        ]);

        session()->forget('cart');
        return redirect()->route('checkout.success');
    }

    public function downloadInvoice()
    {
        $order = session()->get('last_order');
        if (!$order) {
            return redirect()->route('home');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('order'));
        return $pdf->download('FreshFoodTastic-Invoice-' . $order['id'] . '.pdf');
    }
}
