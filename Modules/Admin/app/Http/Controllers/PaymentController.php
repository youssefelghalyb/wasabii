<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\PaymentMethod;
use Modules\Core\Models\Invoice;
use Modules\Core\Models\Payment;
use Modules\Core\Services\PaymentService;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function index(Request $request)
    {
        $payments = Payment::with(['invoice.client', 'recorder'])->latest('paid_at')->latest('id')->paginate(20);

        return view('admin::payments.index', ['payments' => $payments, 'total' => Payment::sum('amount')]);
    }

    public function store(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.max(0.01, $invoice->balance)],
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'reference' => ['nullable', 'max:120'], 'note' => ['nullable', 'max:500'],
        ], ['amount.max' => 'The payment is more than the remaining balance ('.money($invoice->balance).').']);

        $this->payments->record($invoice, $request->user(), $data, $request->boolean('send_receipt', true));

        return back()->with('success', 'Payment recorded.');
    }

    public function destroy(Payment $payment)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->payments->delete($payment);

        return back()->with('success', 'Payment removed.');
    }
}
