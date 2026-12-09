<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Create invoice — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Create invoice</h1>

        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('seller.invoices.store') }}">
            @csrf

            <p>
                <label for="type">Type</label>
                <select id="type" name="type" required>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type') === $type->value)>
                            {{ $type->value }}
                        </option>
                    @endforeach
                </select>
            </p>

            <fieldset>
                <legend>Item</legend>

                <p>
                    <label for="product_id">Product</label>
                    <select id="product_id" name="items[0][product_id]" required>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected((string) old('items.0.product_id') === (string) $product->id)>
                                {{ $product->title }} (stock: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </p>

                <p>
                    <label for="quantity">Quantity</label>
                    <input id="quantity" name="items[0][quantity]" type="number" min="1" step="1" value="{{ old('items.0.quantity', 1) }}" required>
                </p>

                <p>
                    <label for="unit_price">Unit price</label>
                    <input id="unit_price" name="items[0][unit_price]" type="number" min="0" step="0.01" value="{{ old('items.0.unit_price', '0.00') }}" required>
                </p>
            </fieldset>

            <button type="submit">Create invoice</button>
        </form>

        <p><a href="{{ route('seller.invoices.index') }}">Back to invoices</a></p>
    </main>
</body>
</html>
