<?php

namespace Modules\Core\Services;

use Illuminate\Support\Facades\Mail;
use Modules\Core\Enums\InvoiceStatus;
use Modules\Core\Mail\InvoiceIssuedMail;
use Modules\Core\Mail\InvoiceReminderMail;
use Modules\Core\Models\Invoice;

class InvoiceService extends Service
{
    public function __construct(private NotificationRecipients $recipients) {}

    /**
     * @param  array<string, mixed>  $data  invoice attributes
     * @param  array<int, array{description: string, quantity: numeric, unit_price: numeric}>  $items
     */
    public function create(array $data, array $items): Invoice
    {
        return $this->transaction(function () use ($data, $items) {
            $invoice = new Invoice($data);
            $invoice->number = $data['number'] ?? $this->nextNumber();
            $invoice->status ??= InvoiceStatus::Draft;
            $invoice->save();

            $this->syncItems($invoice, $items);
            $invoice->logActivity("Invoice {$invoice->number} created");

            return $invoice->refresh();
        });
    }

    public function update(Invoice $invoice, array $data, array $items): Invoice
    {
        return $this->transaction(function () use ($invoice, $data, $items) {
            $invoice->update($data);
            $this->syncItems($invoice, $items);
            $this->refreshStatus($invoice);

            return $invoice->refresh();
        });
    }

    public function delete(Invoice $invoice): void
    {
        $invoice->delete();
    }

    public function send(Invoice $invoice, bool $reminder = false): Invoice
    {
        if ($invoice->status === InvoiceStatus::Draft) {
            $invoice->forceFill(['status' => InvoiceStatus::Sent])->save();
        }

        $invoice->forceFill(['sent_at' => now()])->save();
        Mail::to($this->recipients->client($invoice->client))
            ->send($reminder ? new InvoiceReminderMail($invoice) : new InvoiceIssuedMail($invoice));
        $invoice->logActivity($reminder ? 'Payment reminder sent' : 'Invoice sent to client');

        return $invoice;
    }

    public function cancel(Invoice $invoice): void
    {
        $invoice->update(['status' => InvoiceStatus::Cancelled]);
    }

    /** Replace the invoice lines and recompute subtotal, tax and total. */
    public function syncItems(Invoice $invoice, array $items): void
    {
        $invoice->items()->delete();
        $subtotal = 0;

        foreach (array_values($items) as $i => $item) {
            $quantity = (float) ($item['quantity'] ?? 1);
            $price = (float) ($item['unit_price'] ?? 0);
            $amount = round($quantity * $price, 2);
            $subtotal += $amount;

            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $quantity,
                'unit_price' => $price,
                'amount' => $amount,
                'position' => $i + 1,
            ]);
        }

        $tax = round($subtotal * ((float) $invoice->tax_rate / 100), 2);
        $invoice->forceFill([
            'subtotal' => round($subtotal, 2),
            'tax_amount' => $tax,
            'total' => round($subtotal + $tax, 2),
        ])->save();
    }

    /** Derive paid / partial / overdue from payments and the due date. */
    public function refreshStatus(Invoice $invoice): Invoice
    {
        if (in_array($invoice->status, [InvoiceStatus::Draft, InvoiceStatus::Cancelled], true)) {
            return $invoice;
        }

        $paid = (float) $invoice->payments()->sum('amount');
        $status = match (true) {
            $invoice->total > 0 && $paid >= (float) $invoice->total => InvoiceStatus::Paid,
            $paid > 0 && $invoice->due_date->isPast() => InvoiceStatus::Overdue,
            $paid > 0 => InvoiceStatus::Partial,
            $invoice->due_date->isPast() => InvoiceStatus::Overdue,
            default => InvoiceStatus::Sent,
        };

        $invoice->forceFill([
            'amount_paid' => round($paid, 2),
            'status' => $status,
            'paid_at' => $status === InvoiceStatus::Paid ? ($invoice->paid_at ?? now()) : null,
        ])->save();

        return $invoice;
    }

    /** Flag unpaid invoices that passed their due date. Run daily by the scheduler. */
    public function markOverdue(): int
    {
        return Invoice::whereIn('status', [InvoiceStatus::Sent->value, InvoiceStatus::Partial->value])
            ->whereDate('due_date', '<', today())
            ->update(['status' => InvoiceStatus::Overdue->value]);
    }

    public function nextNumber(): string
    {
        $prefix = config('core.billing.invoice_prefix').'-'.now()->format('Y').'-';
        $last = Invoice::where('number', 'like', $prefix.'%')->orderByDesc('number')->value('number');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
