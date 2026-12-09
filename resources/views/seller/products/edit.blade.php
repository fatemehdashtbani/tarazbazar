<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Edit product — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Edit product</h1>

        @include('seller.products._form', [
            'action' => route('seller.products.update', $product),
            'method' => 'PUT',
            'submitLabel' => 'Save changes',
        ])

        <p><a href="{{ route('seller.products.index') }}">Back to products</a></p>
    </main>
</body>
</html>
