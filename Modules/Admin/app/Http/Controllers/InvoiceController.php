<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\InvoiceRequest;
use Modules\Core\Models\Client;
use Modules\Core\Models\Invoice;
use Modules\Core\Models\Project;
use Modules\Core\Services\InvoiceService;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceService $invoices) {}

    public function index(Request $request)
    {
        $invoices = Invoice::with(['client', 'project'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->client, fn ($q, $c) => $q->where('client_id', $c))
            ->when($request->q, fn ($q, $s) => $q->where('number', 'like', "%$s%"))
            ->latest('issue_date')->latest('id')->paginate(15)->withQueryString();

        return view('admin::invoices.index', ['invoices' => $invoices, 'clients' => Client::orderBy('company')->get(['id', 'company'])]);
    }

    public function create(Request $request)
    {
        $invoice = new Invoice([
            'client_id' => $request->client, 'project_id' => $request->project, 'issue_date' => today(),
            'due_date' => today()->addDays(config('core.billing.payment_terms_days')), 'tax_rate' => config('core.billing.default_tax_rate'),
        ]);
        if ($request->project && ($p = Project::find($request->project))) {
            $invoice->client_id = $p->client_id;
        }

        return view('admin::invoices.form', $this->formData($invoice) + ['items' => [['description' => '', 'quantity' => 1, 'unit_price' => '']]]);
    }

    public function store(InvoiceRequest $request)
    {
        $invoice = $this->invoices->create($request->invoiceData(), $request->items());

        if ($request->input('action') === 'send') {
            $this->invoices->send($invoice);

            return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice created and emailed to the client.');
        }

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Draft invoice saved.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'items', 'payments.recorder']);

        return view('admin::invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $items = $invoice->items->map(fn ($i) => ['description' => $i->description, 'quantity' => (float) $i->quantity, 'unit_price' => (float) $i->unit_price])->all();

        return view('admin::invoices.form', $this->formData($invoice) + ['items' => $items]);
    }

    public function update(InvoiceRequest $request, Invoice $invoice)
    {
        $this->invoices->update($invoice, $request->invoiceData(), $request->items());

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->invoices->delete($invoice);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted.');
    }

    public function send(Invoice $invoice)
    {
        $this->invoices->send($invoice);

        return back()->with('success', 'Invoice emailed to the client.');
    }

    public function remind(Invoice $invoice)
    {
        $this->invoices->send($invoice, reminder: true);

        return back()->with('success', 'Payment reminder sent.');
    }

    public function cancel(Invoice $invoice)
    {
        $this->invoices->cancel($invoice);

        return back()->with('success', 'Invoice cancelled.');
    }

    private function formData(Invoice $invoice): array
    {
        return [
            'invoice' => $invoice,
            'clients' => Client::orderBy('company')->get(['id', 'company']),
            'projects' => Project::orderBy('title')->get(['id', 'title', 'client_id']),
        ];
    }
}
