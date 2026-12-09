<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>محصولات — تاراز بازار</title>
</head>
<body>
    <main>
        <h1>محصولات</h1>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <p><a href="{{ route('seller.products.create') }}">ایجاد محصول</a></p>

        @if ($products->isEmpty())
            <p>هنوز محصولی ثبت نشده است.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>عنوان</th>
                        <th>وضعیت انتشار</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td><a href="{{ route('seller.products.show', $product) }}">{{ $product->title }}</a></td>
                            <td>
                                <span>{{ $product->is_published ? 'منتشر شده' : 'پیش‌نویس' }}</span>

                                <form method="POST" action="{{ route('seller.products.visibility.update', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_published" value="{{ $product->is_published ? '0' : '1' }}">
                                    <button type="submit">{{ $product->is_published ? 'لغو انتشار' : 'انتشار' }}</button>
                                </form>
                            </td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <a href="{{ route('seller.products.edit', $product) }}">ویرایش</a>

                                <form method="POST" action="{{ route('seller.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $products->links() }}
        @endif

        <p><a href="{{ route('seller.dashboard') }}">بازگشت به داشبورد</a></p>
    </main>
</body>
</html>
