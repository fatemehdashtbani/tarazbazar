<?php

namespace Tests\Feature\Invoices;

use App\Models\Invoice;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_search_invoices_by_buyer_name(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Invoice::factory()->for($store)->create(['customer_name' => 'Sara Ahmadi']);
        Invoice::factory()->for($store)->create(['customer_name' => 'Reza Karimi']);

        $this->actingAs($seller)
            ->get(route('seller.invoices.index', ['q' => 'Sara']))
            ->assertOk()
            ->assertSee('Sara Ahmadi')
            ->assertDontSee('Reza Karimi');
    }

    public function test_seller_can_search_an_invoice_by_its_number(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $invoice = Invoice::factory()->for($store)->create(['total_amount' => '987000.00']);

        $this->actingAs($seller)
            ->get(route('seller.invoices.index', ['q' => (string) $invoice->id]))
            ->assertOk()
            ->assertSee('#'.$invoice->id);
    }

    public function test_seller_can_filter_invoices_by_type(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Invoice::factory()->for($store)->create(['customer_name' => 'Sale buyer']);
        Invoice::factory()->buy()->for($store)->create(['customer_name' => 'Purchase supplier']);

        $this->actingAs($seller)
            ->get(route('seller.invoices.index', ['type' => 'buy']))
            ->assertOk()
            ->assertDontSee('Sale buyer')
            ->assertSee('Purchase supplier');

        $this->actingAs($seller)
            ->get(route('seller.invoices.index', ['type' => 'sell']))
            ->assertOk()
            ->assertSee('Sale buyer')
            ->assertDontSee('Purchase supplier');
    }

    public function test_invoice_search_stays_inside_the_sellers_store(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Invoice::factory()->create(['customer_name' => 'Foreign buyer']);

        $this->actingAs($seller)
            ->get(route('seller.invoices.index', ['q' => 'Foreign']))
            ->assertOk()
            ->assertDontSee('Foreign buyer')
            ->assertSee('فاکتوری با این جستجو پیدا نشد.');
    }
}
