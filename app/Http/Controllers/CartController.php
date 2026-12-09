<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Cart;
use App\Models\Product;
use App\Support\StoreId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $carts = $request->user()->carts()->with('product')->orderBy('id')->get();
        $total = $carts->sum(fn ($cart) => $cart->product->price * $cart->quantity);

        return view('cart', compact('carts', 'total'));
    }

    public function store(Request $request, string $id)
    {
        $request->validate(['quantity' => 'nullable|integer|min:1|max:1000000']);
        $quantity = (int) ($request->input('quantity') ?? 1);

        DB::transaction(function () use ($request, $id, $quantity) {
            Account::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $product = Product::lockForUpdate()->findOrFail($id);

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages(['quantity' => 'Insufficient product stock.']);
            }

            $cart = $request->user()->carts()->where('product_id', $id)->lockForUpdate()->first();

            if ($cart) {
                $cart->increment('quantity', $quantity);
            } else {
                Cart::create([
                    'id' => StoreId::next(Cart::class, 'CA'),
                    'account_id' => $request->user()->id,
                    'product_id' => $id,
                    'quantity' => $quantity,
                ]);
            }

            $product->decrement('stock', $quantity);
        }, 3);

        return redirect()->route('cart')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, string $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:1000000']);
        $ownedCart = $request->user()->carts()->findOrFail($id);

        DB::transaction(function () use ($request, $ownedCart, $id) {
            Account::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $product = Product::lockForUpdate()->findOrFail($ownedCart->product_id);
            $cart = $request->user()->carts()->lockForUpdate()->findOrFail($id);
            $difference = (int) $request->quantity - $cart->quantity;

            if ($difference > $product->stock) {
                throw ValidationException::withMessages(['quantity' => 'Insufficient product stock.']);
            }

            $product->update(['stock' => $product->stock - $difference]);
            $cart->update(['quantity' => (int) $request->quantity]);
        }, 3);

        return redirect()->route('cart')->with('success', 'Cart updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        $ownedCart = $request->user()->carts()->findOrFail($id);

        DB::transaction(function () use ($request, $ownedCart, $id) {
            Account::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $product = Product::lockForUpdate()->findOrFail($ownedCart->product_id);
            $cart = $request->user()->carts()->lockForUpdate()->findOrFail($id);
            $product->increment('stock', $cart->quantity);
            $cart->delete();
        }, 3);

        return redirect()->route('cart')->with('success', 'Product removed from cart.');
    }
}
