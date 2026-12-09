<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>ایجاد فاکتور — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>ایجاد فاکتور</h1>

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
                <label for="type">نوع فاکتور</label>
                <select id="type" name="type" required>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type') === $type->value)>
                            {{ $type->label() }}
                        </option>
                    @endforeach
                </select>
            </p>

            <fieldset>
                <legend>قلم فاکتور</legend>

                <p>
                    <label for="product_id">محصول</label>
                    <select id="product_id" name="items[0][product_id]" required>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected((string) old('items.0.product_id') === (string) $product->id)>
                                {{ $product->title }} (موجودی: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </p>

                <p>
                    <label for="quantity">تعداد</label>
                    <input id="quantity" name="items[0][quantity]" type="number" min="1" step="1" value="{{ old('items.0.quantity', 1) }}" required>
                </p>

                <p>
                    <label for="unit_price">قیمت واحد</label>
                    <input id="unit_price" name="items[0][unit_price]" type="number" min="0" step="0.01" value="{{ old('items.0.unit_price', '0.00') }}" required>
                </p>
            </fieldset>

            <button type="submit">ایجاد فاکتور</button>
        </form>

        <p><a href="{{ route('seller.invoices.index') }}">بازگشت به فاکتورها</a></p>
    </main>
</body>
</html>
