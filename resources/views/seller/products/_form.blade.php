@if ($errors->has('product'))
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
        {{ $errors->first('product') }}
    </div>
@endif

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5">
    @csrf

    @isset($method)
        @method($method)
    @endisset

    <div>
        <label for="title" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">عنوان</label>
        <input id="title" name="title" type="text" value="{{ old('title', $product->title ?? '') }}" required
               class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">

        @error('title')
            <p class="mt-2 text-xs text-red-600" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">قیمت (تومان)</label>
        <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price ?? '') }}" required
               class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">

        @error('price')
            <p class="mt-2 text-xs text-red-600" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">موجودی</label>
        <input id="stock" name="stock" type="number" step="1" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required
               class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">

        @error('stock')
            <p class="mt-2 text-xs text-red-600" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <button type="submit"
                class="rounded-lg bg-slate-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
            {{ $submitLabel }}
        </button>
    </div>
</form>
