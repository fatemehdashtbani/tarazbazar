<?php

namespace App\Services;

use App\Enums\StorePlan;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public const FREE_PLAN_PRODUCT_LIMIT = 50;

    /**
     * Directory of the public disk that holds the product images.
     */
    public const IMAGE_DIRECTORY = 'products';

    /**
     * Create a product for the given store, enforcing the free plan limit.
     *
     * @param  array{title: string, price: numeric-string|int|float, stock: int, image?: UploadedFile|null}  $attributes
     *
     * @throws ValidationException
     */
    public function create(Store $store, array $attributes): Product
    {
        if ($store->plan === StorePlan::Free && $store->products()->count() >= self::FREE_PLAN_PRODUCT_LIMIT) {
            throw ValidationException::withMessages([
                'product' => sprintf(
                    'به سقف %d کالا در پلن رایگان رسیده‌اید. برای افزودن کالای بیشتر به پلن ویژه ارتقا دهید.',
                    self::FREE_PLAN_PRODUCT_LIMIT,
                ),
            ]);
        }

        return $store->products()->create($this->withImage($store, $attributes));
    }

    /**
     * Update the given product and replace its image when a new one is uploaded.
     *
     * @param  array{title?: string, price?: numeric-string|int|float, stock?: int, image?: UploadedFile|null}  $attributes
     */
    public function update(Product $product, array $attributes): Product
    {
        $product->update($this->withImage($product->store, $attributes, $product));

        return $product;
    }

    /**
     * Soft delete the given product and remove its image file.
     */
    public function delete(Product $product): void
    {
        $this->deleteImage($product->image_path);

        $product->delete();
    }

    /**
     * Store a new image when one is present and drop the upload from the attributes.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function withImage(Store $store, array $attributes, ?Product $product = null): array
    {
        $image = $attributes['image'] ?? null;

        unset($attributes['image']);

        if (! $image instanceof UploadedFile) {
            return $attributes;
        }

        if ($product !== null) {
            $this->deleteImage($product->image_path);
        }

        $attributes['image_path'] = $image->store(
            self::IMAGE_DIRECTORY.'/'.$store->getKey(),
            'public',
        );

        return $attributes;
    }

    /**
     * Remove an image file from the public disk when the path is known.
     */
    private function deleteImage(?string $path): void
    {
        if (filled($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
