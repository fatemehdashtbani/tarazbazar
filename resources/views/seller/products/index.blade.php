<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Products — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Products</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <p><a href="{{ route('seller.products.create') }}">Create product</a></p>

        @if ($products->isEmpty())
            <p>No products yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Visibility</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td><a href="{{ route('seller.products.show', $product) }}">{{ $product->title }}</a></td>
                            <td>
                                <span>{{ $product->is_published ? 'Published' : 'Draft' }}</span>

                                <form method="POST" action="{{ route('seller.products.visibility.update', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_published" value="{{ $product->is_published ? '0' : '1' }}">
                                    <button type="submit">{{ $product->is_published ? 'Unpublish' : 'Publish' }}</button>
                                </form>
                            </td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <a href="{{ route('seller.products.edit', $product) }}">Edit</a>

                                <form method="POST" action="{{ route('seller.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $products->links() }}
        @endif

        <p><a href="{{ route('seller.dashboard') }}">Back to dashboard</a></p>
    </main>
</body>
</html>
