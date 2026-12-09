<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $product->title }} — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>{{ $product->title }}</h1>

        <dl>
            <dt>قیمت</dt>
            <dd>{{ $product->price }} تومان</dd>
            <dt>موجودی</dt>
            <dd>{{ $product->stock }} عدد</dd>
            <dt>وضعیت انتشار</dt>
            <dd>{{ $product->is_published ? 'منتشر شده' : 'پیش‌نویس' }}</dd>
        </dl>

        <p><a href="{{ route('seller.products.edit', $product) }}">ویرایش</a></p>
        <p><a href="{{ route('seller.products.index') }}">بازگشت به محصولات</a></p>
    </main>
</body>
</html>
