<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Seller dashboard — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Seller dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}.</p>
        <p>Store: {{ auth()->user()->store->name }}</p>
    </main>
</body>
</html>
