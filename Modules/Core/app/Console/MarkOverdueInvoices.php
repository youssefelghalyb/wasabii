<?php

namespace Modules\Core\Console;

use Illuminate\Console\Command;
use Modules\Core\Services\InvoiceService;

class MarkOverdueInvoices extends Command
{
    protected $signature = 'wasabii:mark-overdue';

    protected $description = 'Flag unpaid invoices that are past their due date';

    public function handle(InvoiceService $invoices): int
    {
        $this->info($invoices->markOverdue().' invoice(s) marked overdue.');

        return self::SUCCESS;
    }
}
