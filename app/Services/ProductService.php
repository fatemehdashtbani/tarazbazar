<?php

namespace App\Services;

use App\Enums\PlanResource;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductService
{
    /**
     * Directory of the public disk that holds the product images.
     */
    public const IMAGE_DIRECTORY = 'products';

    public function __construct(private readonly PlanLimitService $limits) {}

    /**
     * Create a product for the given store, enforcing the plan limit.
     *
     * @param  array{title: string, price: numeric-string|int|float, stock: int, image?: UploadedFile|null}  $attributes
     *
     * @throws ValidationException
     */
    public function create(Store $store, array $attributes): Product
    {
        return DB::transaction(function () use ($store, $attributes): Product {
            $lockedStore = Store::query()->whereKey($store->getKey())->lockForUpdate()->firstOrFail();

            $this->limits->ensureCanCreate(
                $lockedStore,
                PlanResource::Products,
                $lockedStore->products()->count(),
            );

            return $lockedStore->products()->create($this->withImage($lockedStore, $attributes));
        });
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
