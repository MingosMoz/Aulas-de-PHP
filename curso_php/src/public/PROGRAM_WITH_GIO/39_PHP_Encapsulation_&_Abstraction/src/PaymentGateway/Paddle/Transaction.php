<?php

declare(strict_types=1); 

namespace App\PaymentGateway\Paddle;

class Transaction
{
    private float $amount;

    public function __construct(float $amount)
    {
        $this->amount = $amount;
    }

    public function process(): void
    {
        echo "Processando pagamento de {$this->amount} MZN...\n";
    }
}