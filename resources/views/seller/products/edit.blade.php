<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>ویرایش محصول — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>ویرایش محصول</h1>

        @include('seller.products._form', [
            'action' => route('seller.products.update', $product),
            'method' => 'PUT',
            'submitLabel' => 'ذخیره تغییرات',
        ])

        <p><a href="{{ route('seller.products.index') }}">بازگشت به محصولات</a></p>
    </main>
</body>
</html>
