<?php

declare(strict_types=1);

namespace App\Services;

use App\Services\PaymentGatewayServiceInterface;

class InvoiceService
{
    public function __construct(
        private SalesTaxService $salesTaxService,
        private PaymentGatewayInterface $paymentGateway,
        private EmailService $emailService
    ) {}

    public function process(array $customer, float $amount): bool
    {
        $tax = $this->salesTaxService->calculate($amount, $customer);

        if (! $this->paymentGateway->charge($customer, $amount, $tax)) {
            return false;
        }

        $this->emailService->send($customer, 'receipt');

        echo 'Invoice has been processed<br />';

        return true;
    }
}