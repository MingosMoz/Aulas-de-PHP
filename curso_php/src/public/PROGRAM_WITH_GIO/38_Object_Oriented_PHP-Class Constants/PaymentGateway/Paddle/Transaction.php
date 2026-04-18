<?php

declare(strict_types=1);

namespace PaymentGateway\Paddle;

use PaymentGateway\Paddle\CustomerProfile;

class Transaction
{
    public const STATUS_PAID = 'paid';
    public const STATUS_PENDING = 'pending';
    public const STATUS_DECLINED = 'declined';

    public function __construct()
    {
        echo "Transaction instanciado com sucesso.\n";
        var_dump(new CustomerProfile());
    }
}