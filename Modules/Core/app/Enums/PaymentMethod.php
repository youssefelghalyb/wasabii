<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum PaymentMethod: string
{
    use EnumHelpers;

    case BankTransfer = 'bank_transfer';
    case Card = 'card';
    case Cash = 'cash';
    case Cheque = 'cheque';
    case Other = 'other';
}
