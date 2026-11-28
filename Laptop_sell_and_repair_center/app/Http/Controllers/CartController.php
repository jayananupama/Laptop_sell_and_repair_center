<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->cartItems()->with('product.brand')->get();

        return view('cart.index', compact('items'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:10']]);
        abort_if($product->stock < 1, 422, 'This item is out of stock.');

        $item = Cart::firstOrNew(['user_id' => $request->user()->id, 'product_id' => $product->id]);
        $item->quantity = min($product->stock, $item->exists ? $item->quantity + ($data['quantity'] ?? 1) : ($data['quantity'] ?? 1));
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Added to your cart.');
    }

    public function update(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id, 404);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:10']]);
        abort_if($data['quantity'] > $cart->product->stock, 422, 'The requested quantity is not available.');
        $cart->update($data);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id, 404);
        $cart->delete();

        return back()->with('success', 'Item removed from your cart.');
    }
}
