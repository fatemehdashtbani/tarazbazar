@if ($errors->has('product'))
    <p role="alert">{{ $errors->first('product') }}</p>
@endif

<form method="POST" action="{{ $action }}">
    @csrf

    @isset($method)
        @method($method)
    @endisset

    <p>
        <label for="title">عنوان</label>
        <input id="title" name="title" type="text" value="{{ old('title', $product->title ?? '') }}" required>
    </p>

    @error('title')
        <p role="alert">{{ $message }}</p>
    @enderror

    <p>
        <label for="price">قیمت (تومان)</label>
        <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price ?? '') }}" required>
    </p>

    @error('price')
        <p role="alert">{{ $message }}</p>
    @enderror

    <p>
        <label for="stock">موجودی</label>
        <input id="stock" name="stock" type="number" step="1" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required>
    </p>

    @error('stock')
        <p role="alert">{{ $message }}</p>
    @enderror

    <button type="submit">{{ $submitLabel }}</button>
</form>
