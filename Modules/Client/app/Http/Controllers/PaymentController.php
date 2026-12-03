<?php

namespace Modules\Client\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Core\Models\Payment;

class PaymentController extends Controller
{
    use Concerns;

    public function __invoke()
    {
        $payments = Payment::whereHas('invoice', fn ($q) => $q->forClient($this->clientId())->visibleToClient())->with('invoice')->latest('paid_at')->get();

        return view('client::payments.index', ['payments' => $payments, 'total' => $payments->sum('amount')]);
    }
}
