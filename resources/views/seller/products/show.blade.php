<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $product->title }} — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>{{ $product->title }}</h1>

        <dl>
            <dt>Price</dt>
            <dd>{{ $product->price }}</dd>
            <dt>Stock</dt>
            <dd>{{ $product->stock }}</dd>
        </dl>

        <p><a href="{{ route('seller.products.edit', $product) }}">Edit</a></p>
        <p><a href="{{ route('seller.products.index') }}">Back to products</a></p>
    </main>
</body>
</html>
