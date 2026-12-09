<?php

namespace Tests\Feature;

use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_the_demo_accounts_and_store(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@tarazbazar.com')->sole();

        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue(Hash::check('password', $admin->password));

        $store = Store::where('slug', 'digistore')->sole();

        $this->assertSame('دیجی‌استور', $store->name);
        $this->assertSame(StorePlan::Pro, $store->plan);
        $this->assertSame(StoreStatus::Active, $store->status);
        $this->assertSame(5, $store->products()->count());
        $this->assertSame(5, $store->products()->where('is_published', true)->count());

        $seller = User::where('email', 'seller@tarazbazar.com')->sole();

        $this->assertSame(UserRole::Seller, $seller->role);
        $this->assertSame($store->id, $seller->store_id);
        $this->assertTrue(Hash::check('password', $seller->password));

        $suspendedUser = User::where('email', 'suspended@tarazbazar.com')->sole();

        $this->assertSame(UserRole::Seller, $suspendedUser->role);
        $this->assertSame(StoreStatus::Suspended, $suspendedUser->store->status);
    }
}
