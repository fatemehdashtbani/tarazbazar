<?php

namespace Tests\Feature\Team;

use App\Enums\StorePermission;
use App\Enums\StoreRole;
use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreMembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_makes_the_creator_the_store_owner(): void
    {
        $this->post(route('register.store'), [
            'name' => 'مریم رضایی',
            'phone' => '09121234567',
            'email' => 'maryam@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'store_name' => 'Taraz Textiles',
        ])->assertRedirect(route('seller.dashboard'));

        $user = User::where('email', 'maryam@example.com')->sole();

        $this->assertDatabaseHas('store_memberships', [
            'user_id' => $user->id,
            'store_id' => $user->store_id,
            'role' => StoreRole::Owner->value,
        ]);
    }

    public function test_owner_sees_the_team_page(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->create())->create();
        $member = $this->member($store, StoreRole::Accountant, 'accountant@example.com');

        $this->actingAs($owner)
            ->get(route('seller.team.index'))
            ->assertOk()
            ->assertSee($member->name)
            ->assertSee('ماتریس دسترسی');
    }

    public function test_manager_can_view_the_team_but_cannot_change_it(): void
    {
        $store = Store::factory()->create();
        $manager = $this->member($store, StoreRole::Manager);

        $this->actingAs($manager)
            ->get(route('seller.team.index'))
            ->assertOk();

        $this->actingAs($manager)
            ->post(route('seller.team.store'), [
                'email' => 'new@example.com',
                'role' => StoreRole::Manager->value,
            ])
            ->assertForbidden();
    }

    public function test_accountant_can_view_products_but_cannot_create_one(): void
    {
        $store = Store::factory()->create();
        $accountant = $this->member($store, StoreRole::Accountant);
        Product::factory()->for($store)->create();

        $this->actingAs($accountant)
            ->get(route('seller.products.index'))
            ->assertOk();

        $this->actingAs($accountant)
            ->get(route('seller.products.create'))
            ->assertForbidden();
    }

    public function test_inventory_manager_can_update_but_not_delete_a_product(): void
    {
        $store = Store::factory()->create();
        $inventory = $this->member($store, StoreRole::Inventory);
        $product = Product::factory()->for($store)->create();

        $this->actingAs($inventory)
            ->get(route('seller.products.edit', $product))
            ->assertOk();

        $this->actingAs($inventory)
            ->delete(route('seller.products.destroy', $product))
            ->assertForbidden();

        $this->assertModelExists($product);
    }

    public function test_a_user_has_an_independent_role_in_each_store(): void
    {
        $user = User::factory()->create();
        $first = Store::factory()->create();
        $second = Store::factory()->create();

        StoreMembership::factory()->role(StoreRole::Owner)->create([
            'store_id' => $first->id,
            'user_id' => $user->id,
        ]);
        StoreMembership::factory()->role(StoreRole::Inventory)->create([
            'store_id' => $second->id,
            'user_id' => $user->id,
        ]);

        $this->assertSame(StoreRole::Owner, $user->storeRole($first));
        $this->assertSame(StoreRole::Inventory, $user->storeRole($second));
        $this->assertTrue($user->canDoInStore($first, StorePermission::ProductsDelete));
        $this->assertFalse($user->canDoInStore($second, StorePermission::ProductsDelete));
        $this->assertCount(2, $user->stores);
    }

    public function test_owner_adds_an_existing_user_by_email(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->pro()->create())->create();
        $invitee = User::factory()->create(['email' => 'new@example.com']);

        $this->actingAs($owner)
            ->post(route('seller.team.store'), [
                'email' => 'new@example.com',
                'role' => StoreRole::Manager->value,
            ])
            ->assertRedirect(route('seller.team.index'));

        $this->assertDatabaseHas('store_memberships', [
            'store_id' => $store->id,
            'user_id' => $invitee->id,
            'role' => StoreRole::Manager->value,
        ]);

        $invitee->refresh();

        $this->assertSame(UserRole::Seller, $invitee->role);
        $this->assertSame($store->id, $invitee->store_id);

        $this->assertDatabaseHas('audit_logs', [
            'store_id' => $store->id,
            'actor_id' => $owner->id,
            'action' => 'member.added',
        ]);
    }

    public function test_adding_an_unknown_email_fails(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->create())->create();

        $this->actingAs($owner)
            ->post(route('seller.team.store'), [
                'email' => 'nobody@example.com',
                'role' => StoreRole::Manager->value,
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('store_memberships', 1);
    }

    public function test_owner_cannot_assign_the_owner_role_from_the_team_page(): void
    {
        $owner = User::factory()->seller(Store::factory()->create())->create();

        $this->actingAs($owner)
            ->post(route('seller.team.store'), [
                'email' => 'new@example.com',
                'role' => StoreRole::Owner->value,
            ])
            ->assertSessionHasErrors('role');
    }

    public function test_owner_changes_a_member_role_and_the_change_is_audited(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->create())->create();
        $member = $this->member($store, StoreRole::Manager);
        $membership = $store->memberFor($member);

        $this->actingAs($owner)
            ->patch(route('seller.team.update', $membership), [
                'role' => StoreRole::Accountant->value,
            ])
            ->assertRedirect(route('seller.team.index'));

        $this->assertSame(StoreRole::Accountant, $membership->fresh()->role);

        $this->assertDatabaseHas('audit_logs', [
            'store_id' => $store->id,
            'action' => 'member.role_changed',
        ]);
    }

    public function test_the_last_owner_cannot_be_demoted_or_removed(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->create())->create();
        $membership = $store->memberFor($owner);

        $this->actingAs($owner)
            ->patch(route('seller.team.update', $membership), [
                'role' => StoreRole::Manager->value,
            ])
            ->assertSessionHasErrors('member');

        $this->assertSame(StoreRole::Owner, $membership->fresh()->role);

        $this->actingAs($owner)
            ->delete(route('seller.team.destroy', $membership))
            ->assertSessionHasErrors('member');

        $this->assertModelExists($membership);
    }

    public function test_owner_removes_a_member_and_the_user_returns_to_a_customer_account(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->create())->create();
        $member = $this->member($store, StoreRole::Accountant);
        $membership = $store->memberFor($member);

        $this->actingAs($owner)
            ->delete(route('seller.team.destroy', $membership))
            ->assertRedirect(route('seller.team.index'));

        $this->assertDatabaseMissing('store_memberships', ['id' => $membership->id]);

        $member->refresh();

        $this->assertNull($member->store_id);
        $this->assertSame(UserRole::Customer, $member->role);

        $this->assertDatabaseHas('audit_logs', [
            'store_id' => $store->id,
            'action' => 'member.removed',
        ]);
    }

    public function test_a_membership_of_another_store_cannot_be_changed(): void
    {
        $owner = User::factory()->seller(Store::factory()->create())->create();
        $foreignStore = Store::factory()->create();
        $foreignMembership = StoreMembership::factory()->create(['store_id' => $foreignStore->id]);

        $this->actingAs($owner)
            ->patch(route('seller.team.update', $foreignMembership), [
                'role' => StoreRole::Manager->value,
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('seller.team.destroy', $foreignMembership))
            ->assertNotFound();

        $this->assertModelExists($foreignMembership);
    }

    public function test_a_user_with_a_store_but_no_membership_is_refused(): void
    {
        $store = Store::factory()->create();
        $user = User::factory()->create(['role' => UserRole::Seller, 'store_id' => $store->id]);
        $user->memberships()->delete();

        $this->actingAs($user)
            ->get(route('seller.products.index'))
            ->assertForbidden();
    }

    /**
     * Create a user with the given role in the store.
     */
    private function member(Store $store, StoreRole $role, ?string $email = null): User
    {
        $user = User::factory()->create($email === null ? [] : ['email' => $email]);
        $user->update(['role' => UserRole::Seller, 'store_id' => $store->id]);

        StoreMembership::factory()->role($role)->create([
            'store_id' => $store->id,
            'user_id' => $user->id,
        ]);

        return $user;
    }
}
