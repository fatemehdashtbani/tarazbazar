<?php

namespace Database\Factories;

use App\Enums\StoreRole;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoreMembership>
 */
class StoreMembershipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'store_id' => Store::factory(),
            'user_id' => User::factory(),
            'role' => StoreRole::Manager,
        ];
    }

    /**
     * Indicate that the member is an owner of the store.
     */
    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => StoreRole::Owner,
        ]);
    }

    /**
     * Set the role of the member.
     */
    public function role(StoreRole $role): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => $role,
        ]);
    }
}
