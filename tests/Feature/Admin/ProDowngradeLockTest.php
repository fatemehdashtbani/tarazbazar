<?php

namespace Tests\Feature\Admin;

use App\Enums\StorePlan;
use App\Enums\StoreRole;
use App\Jobs\DowngradeExpiredProStores;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\PlanLimitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProDowngradeLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_pro_store_keeps_all_data_and_locks_extra_creation_after_downgrade(): void
    {
        config(['plans.limits.free.products' => 2, 'plans.limits.free.invoices' => 2]);

        $store = Store::factory()->pro()->create(['pro_expires_at' => now()->subDay()]);
        $owner = User::factory()->seller($store)->create();
        $member = User::factory()->create(['email' => 'member@example.com']);
        StoreMembership::factory()->role(StoreRole::Accountant)->create([
            'store_id' => $store->id,
            'user_id' => $member->id,
        ]);
        Product::factory()->count(3)->for($store)->create();
        Invoice::factory()->count(3)->for($store)->create();
        User::factory()->create(['email' => 'invitee@example.com']);

        app(DowngradeExpiredProStores::class)->handle(app(AuditLogger::class));

        $store->refresh();
        $this->assertSame(StorePlan::Free, $store->plan);
        $this->assertNull($store->pro_expires_at);
        $this->assertSame(3, $store->products()->count());
        $this->assertSame(3, $store->invoices()->count());
        $this->assertSame(2, $store->memberships()->count());
        $this->assertModelExists($member);
        $this->assertTrue(app(PlanLimitService::class)->hasLockedProData($store));

        $product = $store->products()->firstOrFail();

        $this->actingAs($owner)
            ->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee($product->title)
            ->assertSee('همه اطلاعات دوره Pro شما');

        $this->actingAs($owner)
            ->get(route('seller.team.index'))
            ->assertOk()
            ->assertSee($member->name);

        $this->actingAs($owner)
            ->post(route('seller.products.store'), [
                'title' => 'New product after downgrade',
                'price' => '1000.00',
                'stock' => 1,
            ])
            ->assertSessionHasErrors('product');

        $this->assertSame(3, $store->products()->count());

        $this->actingAs($owner)
            ->post(route('seller.team.store'), [
                'email' => 'invitee@example.com',
                'role' => StoreRole::Manager->value,
            ])
            ->assertSessionHasErrors('member');

        $this->assertSame(2, $store->memberships()->count());
    }

    public function test_manual_plan_change_to_free_preserves_products_invoices_and_members(): void
    {
        config(['plans.limits.free.products' => 2]);

        $admin = User::factory()->admin()->create();
        $store = Store::factory()->pro()->create();
        Product::factory()->count(3)->for($store)->create();
        Invoice::factory()->count(2)->for($store)->create();
        $member = User::factory()->create(['email' => 'accountant@example.com']);
        StoreMembership::factory()->role(StoreRole::Accountant)->create([
            'store_id' => $store->id,
            'user_id' => $member->id,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.stores.plan.update', $store), ['plan' => 'free'])
            ->assertRedirect(route('admin.dashboard'));

        $store->refresh();
        $this->assertSame(StorePlan::Free, $store->plan);
        $this->assertSame(3, $store->products()->count());
        $this->assertSame(2, $store->invoices()->count());
        $this->assertSame(1, $store->memberships()->count());
        $this->assertModelExists($member);
        $this->assertTrue(app(PlanLimitService::class)->hasLockedProData($store));
    }
}
