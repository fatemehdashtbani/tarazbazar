<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Invoices — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Invoices</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <p><a href="{{ route('seller.invoices.create') }}">Create invoice</a></p>

        @if ($invoices->isEmpty())
            <p>No invoices yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Type</th>
                        <th>Items</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td><a href="{{ route('seller.invoices.show', $invoice) }}">#{{ $invoice->id }}</a></td>
                            <td>{{ $invoice->type->value }}</td>
                            <td>{{ $invoice->items_count }}</td>
                            <td>{{ $invoice->total_amount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $invoices->links() }}
        @endif

        <p><a href="{{ route('seller.dashboard') }}">Back to dashboard</a></p>
    </main>
</body>
</html>
