<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Seller dashboard — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Seller dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}.</p>
        <p>Store: {{ auth()->user()->store->name }}</p>
        <p><a href="{{ route('seller.products.index') }}">Products</a></p>
        <p><a href="{{ route('seller.invoices.index') }}">Invoices</a></p>
        <p><a href="{{ route('shop.show', auth()->user()->store) }}">View public storefront</a></p>
    </main>
</body>
</html>
