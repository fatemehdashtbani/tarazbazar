<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->id }} — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Invoice #{{ $invoice->id }}</h1>

        <dl>
            <dt>Type</dt>
            <dd>{{ $invoice->type->value }}</dd>
            <dt>Total</dt>
            <dd>{{ $invoice->total_amount }}</dd>
        </dl>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit price</th>
                    <th>Line total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td>{{ $item->product->title }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->unit_price }}</td>
                        <td>{{ $item->line_total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><a href="{{ route('seller.invoices.index') }}">Back to invoices</a></p>
    </main>
</body>
</html>
