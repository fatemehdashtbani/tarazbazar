<?php

namespace Database\Factories;

use App\Enums\StoreRole;
use App\Enums\UserRole;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => UserRole::Customer,
            'store_id' => null,
        ];
    }

    /**
     * Give every user with an active store an owner membership.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (User $user): void {
            if ($user->store_id === null || $user->memberships()->exists()) {
                return;
            }

            $user->memberships()->create([
                'store_id' => $user->store_id,
                'role' => StoreRole::Owner,
            ]);
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is a platform admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
            'store_id' => null,
            'is_super_admin' => true,
        ]);
    }

    /**
     * Indicate that the user is a seller of the given store.
     */
    public function seller(?Store $store = null): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Seller,
            'store_id' => $store?->getKey() ?? Store::factory(),
        ]);
    }

    /**
     * Indicate that the user is a seller of a suspended store.
     */
    public function suspendedSeller(): static
    {
        return $this->seller(Store::factory()->suspended()->create());
    }

    /**
     * Indicate that the user is a customer.
     */
    public function customer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Customer,
            'store_id' => null,
        ]);
    }
}
