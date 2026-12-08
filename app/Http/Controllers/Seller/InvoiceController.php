<?php

namespace App\Http\Controllers\Seller;

use App\Enums\InvoiceType;
use App\Http\Controllers\Concerns\ResolvesCurrentStore;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    use ResolvesCurrentStore;

    /**
     * Display the invoices of the authenticated seller's store.
     */
    public function index(Request $request): View
    {
        $invoices = $this->currentStore($request)
            ->invoices()
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('seller.invoices.index', [
            'invoices' => $invoices,
        ]);
    }

    /**
     * Show the form for creating an invoice.
     */
    public function create(Request $request): View
    {
        return view('seller.invoices.create', [
            'products' => $this->currentStore($request)->products()->orderBy('title')->get(),
            'types' => InvoiceType::cases(),
        ]);
    }

    /**
     * Store a newly created invoice for the authenticated seller's store.
     */
    public function store(StoreInvoiceRequest $request, InvoiceService $invoices): RedirectResponse
    {
        $invoices->create(
            $this->currentStore($request),
            InvoiceType::from($request->validated('type')),
            $request->validated('items'),
        );

        return redirect()
            ->route('seller.invoices.index')
            ->with('status', 'Invoice created.');
    }

    /**
     * Display the given invoice.
     */
    public function show(Request $request, Invoice $invoice): View
    {
        $invoice = $this->currentStore($request)
            ->invoices()
            ->with('items.product')
            ->findOrFail($invoice->getKey());

        return view('seller.invoices.show', [
            'invoice' => $invoice,
        ]);
    }
}
