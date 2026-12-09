<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Create product — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Create product</h1>

        @include('seller.products._form', [
            'action' => route('seller.products.store'),
            'submitLabel' => 'Create product',
        ])

        <p><a href="{{ route('seller.products.index') }}">Back to products</a></p>
    </main>
</body>
</html>
