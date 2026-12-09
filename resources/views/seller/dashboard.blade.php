<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>داشبورد فروشنده — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>داشبورد فروشنده</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <p>خوش آمدید، {{ auth()->user()->name }}.</p>
        <p>فروشگاه: {{ auth()->user()->store->name }}</p>
        <p><a href="{{ route('seller.products.index') }}">محصولات</a></p>
        <p><a href="{{ route('seller.invoices.index') }}">فاکتورها</a></p>
        <p><a href="{{ route('shop.show', auth()->user()->store) }}">مشاهده فروشگاه عمومی</a></p>
    </main>
</body>
</html>
