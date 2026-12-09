<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>فاکتورها — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>فاکتورها</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <p><a href="{{ route('seller.invoices.create') }}">ایجاد فاکتور</a></p>

        @if ($invoices->isEmpty())
            <p>هنوز فاکتوری ثبت نشده است.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>شماره فاکتور</th>
                        <th>نوع</th>
                        <th>تعداد اقلام</th>
                        <th>مبلغ کل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td><a href="{{ route('seller.invoices.show', $invoice) }}">#{{ $invoice->id }}</a></td>
                            <td>{{ $invoice->type->label() }}</td>
                            <td>{{ $invoice->items_count }}</td>
                            <td>{{ $invoice->total_amount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $invoices->links() }}
        @endif

        <p><a href="{{ route('seller.dashboard') }}">بازگشت به داشبورد</a></p>
    </main>
</body>
</html>
