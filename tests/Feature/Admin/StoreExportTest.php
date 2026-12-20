<?php

namespace Tests\Feature\Admin;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_the_filtered_store_list_as_csv(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['name' => 'Alpha Market', 'slug' => 'alpha-market']);
        Product::factory()->count(2)->for($store)->create();
        Invoice::factory()->for($store)->create(['total_amount' => 150000]);
        Store::factory()->pro()->suspended()->create(['name' => 'Beta Boutique']);

        $response = $this->actingAs($admin)->get(route('admin.stores.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename=stores-', $response->headers->get('content-disposition'));

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Alpha Market', $csv);
        $this->assertStringContainsString('Beta Boutique', $csv);
        $this->assertStringContainsString('alpha-market', $csv);
        $this->assertStringContainsString('رایگان', $csv);
        $this->assertStringContainsString('تعلیق‌شده', $csv);
        $this->assertStringContainsString('150000', $csv);

        $filtered = $this->actingAs($admin)->get(route('admin.stores.export', ['plan' => 'pro']));
        $filteredCsv = $filtered->streamedContent();
        $this->assertStringContainsString('Beta Boutique', $filteredCsv);
        $this->assertStringNotContainsString('Alpha Market', $filteredCsv);
    }

    public function test_only_admin_can_export_stores(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($seller)->get(route('admin.stores.export'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.stores.export'))->assertForbidden();

        $this->post('/logout');
        $this->get(route('admin.stores.export'))->assertRedirect(route('login'));
    }
}
