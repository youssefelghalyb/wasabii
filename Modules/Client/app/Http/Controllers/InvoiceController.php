<?php

namespace Modules\Client\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Core\Models\Invoice;

class InvoiceController extends Controller
{
    use Concerns;

    public function index()
    {
        $invoices = Invoice::forClient($this->clientId())->visibleToClient()->with('project')->latest('issue_date')->get();

        return view('client::invoices.index', [
            'invoices' => $invoices,
            'outstanding' => auth()->user()->client->outstandingBalance(),
            'paid' => (float) $invoices->sum('amount_paid'),
        ]);
    }

    public function show($id)
    {
        $invoice = $this->invoiceById($id)->load(['client', 'project', 'items', 'payments']);

        return view('client::invoices.show', compact('invoice'));
    }
}
