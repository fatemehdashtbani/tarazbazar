<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>فاکتور #{{ $invoice->id }} — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>فاکتور #{{ $invoice->id }}</h1>

        <dl>
            <dt>نوع</dt>
            <dd>{{ $invoice->type->label() }}</dd>
            <dt>مبلغ کل</dt>
            <dd>{{ $invoice->total_amount }} تومان</dd>
        </dl>

        <table>
            <thead>
                <tr>
                    <th>محصول</th>
                    <th>تعداد</th>
                    <th>قیمت واحد</th>
                    <th>جمع ردیف</th>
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

        <p><a href="{{ route('seller.invoices.index') }}">بازگشت به فاکتورها</a></p>
    </main>
</body>
</html>
