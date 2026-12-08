<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = Auth::user()->carts()
            ->with('product')
            ->get();

        return view('cart', compact('carts'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = (int) ($request->quantity ?? 1);

        DB::transaction(function () use ($id, $quantity) {
            $product = Product::lockForUpdate()->findOrFail($id);

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient product stock.',
                ]);
            }

            $cart = Auth::user()->carts()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if ($cart) {
                $cart->increment('quantity', $quantity);
            } else {
                Cart::create([
                    'id' => $this->generateId(Cart::class, 'CA'),
                    'account_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            }

            $product->decrement('stock', $quantity);
        });

        return redirect()->route('cart')
            ->with('success', 'Product added to cart.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Auth::user()->carts()->findOrFail($id);

        DB::transaction(function () use ($request, $cart, $id) {
            $product = Product::lockForUpdate()
                ->findOrFail($cart->product_id);

            $cart = Auth::user()->carts()
                ->lockForUpdate()
                ->findOrFail($id);

            $difference = (int) $request->quantity - $cart->quantity;

            if ($difference > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient product stock.',
                ]);
            }

            $product->update([
                'stock' => $product->stock - $difference,
            ]);

            $cart->update([
                'quantity' => $request->quantity,
            ]);
        });

        return back()->with('success', 'Cart updated successfully.');
    }

    public function destroy($id)
    {
        $cart = Auth::user()->carts()->findOrFail($id);

        DB::transaction(function () use ($cart, $id) {
            $product = Product::lockForUpdate()
                ->findOrFail($cart->product_id);

            $cart = Auth::user()->carts()
                ->lockForUpdate()
                ->findOrFail($id);

            $product->increment('stock', $cart->quantity);

            $cart->delete();
        });

        return back()->with('success', 'Product removed from cart.');
    }
}
