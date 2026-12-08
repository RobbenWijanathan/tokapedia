<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function checkout()
    {
        $account = Auth::user();

        $carts = $account->carts()
            ->with('product')
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart')
                ->withErrors(['cart' => 'Your cart is empty.']);
        }

        $total = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });

        return view(
            'transactions.checkout',
            compact('account', 'carts', 'total')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
        ]);

        $transaction = DB::transaction(function () use ($request) {
            $carts = Auth::user()->carts()
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($carts->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $transaction = Transaction::create([
                'id' => $this->generateId(Transaction::class, 'TR'),
                'account_id' => Auth::id(),
                'transaction_date' => now()->toDateString(),
                'shipping_address' => $request->shipping_address,
            ]);

            foreach ($carts as $cart) {
                TransactionDetail::create([
                    'id' => $this->generateId(TransactionDetail::class, 'TD'),
                    'transaction_id' => $transaction->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product->price,
                ]);
            }

            Auth::user()->carts()
                ->whereIn('id', $carts->pluck('id'))
                ->delete();

            return $transaction;
        });

        return redirect()->route(
            'transactions.show',
            ['id' => $transaction->id]
        );
    }

    public function index()
    {
        $transactions = Auth::user()->transactions()
            ->with('details')
            ->get();

        foreach ($transactions as $transaction) {
            $transaction->total = $transaction->details->sum(
                fn ($detail) => $detail->price * $detail->quantity
            );
        }

        return view(
            'transactions.index',
            compact('transactions')
        );
    }

    public function show($id)
    {
        $transaction = Auth::user()->transactions()
            ->with('details.product')
            ->findOrFail($id);

        $total = $transaction->details->sum(
            fn ($detail) => $detail->price * $detail->quantity
        );

        return view(
            'transactions.show',
            compact('transaction', 'total')
        );
    }
}
