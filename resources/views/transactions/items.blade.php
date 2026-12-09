<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead><tr><th scope="col">Product</th><th scope="col">Price</th><th scope="col">Quantity</th><th scope="col">Subtotal</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                @php($price = $receipt ? $item->price : $item->product->price)
                <tr>
                    <td>{{ $receipt ? ($item->product_name ?? $item->product->name) : $item->product->name }}</td>
                    <td class="text-nowrap">Rp {{ number_format($price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-nowrap">Rp {{ number_format($price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
