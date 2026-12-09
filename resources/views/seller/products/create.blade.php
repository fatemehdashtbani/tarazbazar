<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>ایجاد محصول — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>ایجاد محصول</h1>

        @include('seller.products._form', [
            'action' => route('seller.products.store'),
            'submitLabel' => 'ایجاد محصول',
        ])

        <p><a href="{{ route('seller.products.index') }}">بازگشت به محصولات</a></p>
    </main>
</body>
</html>
