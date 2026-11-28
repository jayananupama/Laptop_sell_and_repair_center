<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();
        abort_if($items->isEmpty(), redirect()->route('shop')->with('error', 'Your cart is empty.'));

        return view('cart.checkout', compact('items'));
    }

    public function place(Request $request)
    {
        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $items = $request->user()->cartItems()->with('product')->lockForUpdate()->get();
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $subtotal = 0;
            foreach ($items as $item) {
                $product = $item->product()->lockForUpdate()->first();
                if (! $product || $product->stock < $item->quantity) {
                    throw ValidationException::withMessages(['cart' => $item->product->name.' is no longer available in that quantity.']);
                }
                $subtotal += $product->price * $item->quantity;
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'number' => 'LS-'.Str::upper(Str::random(10)),
                'status' => 'placed',
                'subtotal' => $subtotal,
                'shipping' => 0,
                'total' => $subtotal,
                ...$data,
            ]);

            foreach ($items as $item) {
                $product = $item->product;
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                ]);
                $product->decrement('stock', $item->quantity);
            }

            $request->user()->cartItems()->delete();

            return $order;
        });

        return redirect()->route('account')->with('success', 'Order '.$order->number.' placed successfully.');
    }
}
