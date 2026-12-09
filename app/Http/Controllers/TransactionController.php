<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Support\StoreId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function checkout(Request $request)
    {
        $account = $request->user();
        $carts = $account->carts()->with('product')->orderBy('product_id')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $total = $carts->sum(fn ($cart) => $cart->product->price * $cart->quantity);

        return view('transactions.checkout', compact('account', 'carts', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['shipping_address' => 'required|string|max:2000']);

        $transaction = DB::transaction(function () use ($request, $validated) {
            Account::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $carts = $request->user()->carts()->orderBy('product_id')->get();

            if ($carts->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $products = Product::whereIn('id', $carts->pluck('product_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $carts = $request->user()->carts()->orderBy('product_id')->lockForUpdate()->get();

            foreach ($carts as $cart) {
                $product = $products->get($cart->product_id);

                if (! $product || $cart->quantity < 1 || $product->price < 1 || $product->stock < 0) {
                    throw ValidationException::withMessages(['cart' => 'Your cart contains an invalid purchase. Please update it.']);
                }
            }

            $transaction = Transaction::create([
                'id' => StoreId::next(Transaction::class, 'TR'),
                'account_id' => $request->user()->id,
                'transaction_date' => today(),
                'shipping_address' => $validated['shipping_address'],
            ]);

            foreach ($carts as $cart) {
                $product = $products[$cart->product_id];
                TransactionDetail::create([
                    'id' => StoreId::next(TransactionDetail::class, 'TD'),
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $cart->quantity,
                    'price' => $product->price,
                ]);
            }

            // Stock was reserved when these items were added to the cart.
            $request->user()->carts()->whereIn('id', $carts->pluck('id'))->delete();

            return $transaction;
        }, 3);

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Checkout successful.');
    }

    public function index(Request $request)
    {
        $transactions = $request->user()->transactions()->with('details')
            ->orderByDesc('transaction_date')->orderByDesc('id')->get();

        return view('transactions.index', compact('transactions'));
    }

    public function show(Request $request, string $id)
    {
        $transaction = $request->user()->transactions()->with('details.product')->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }
}
