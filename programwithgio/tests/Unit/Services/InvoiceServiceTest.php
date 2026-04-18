<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\InvoiceService;
use App\Services\SalesTaxService;
use App\Services\PaymentGatewayService;
use App\Services\EmailService;
use PHPUnit\Framework\TestCase;

class InvoiceServiceTest extends TestCase
{
    public function test_it_processes_invoice(): void
    {
        $salesTaxServiceMock = $this->createMock(SalesTaxService::class);
        $gatewayServiceMock = $this->createMock(PaymentGatewayService::class);
        $emailServiceMock = $this->createMock(EmailService::class);

        $salesTaxServiceMock
            ->method('calculate')
            ->willReturn(22.5);

        $gatewayServiceMock
            ->method('charge')
            ->willReturn(true);

        $emailServiceMock
            ->expects($this->once())
            ->method('send')
            ->with(['name' => 'Gio', 'email' => 'gio@example.com'], 'receipt');

        $invoiceService = new InvoiceService(
            $salesTaxServiceMock,
            $gatewayServiceMock,
            $emailServiceMock
        );

        $customer = ['name' => 'Gio', 'email' => 'gio@example.com'];
        $amount = 150.0;

        $result = $invoiceService->process($customer, $amount);

        $this->assertTrue($result);
    }

    public function test_sends_receipt_email_when_invoice_is_processed(): void
    {
        $salesTaxServiceMock = $this->createMock(SalesTaxService::class);
        $gatewayServiceMock = $this->createMock(PaymentGatewayService::class);
        $emailServiceMock = $this->createMock(EmailService::class);

        $salesTaxServiceMock
            ->method('calculate')
            ->willReturn(22.5);

        $gatewayServiceMock
            ->method('charge')
            ->willReturn(true);

        $emailServiceMock
            ->expects($this->once())
            ->method('send')
            ->with(['name' => 'Gio', 'email' => 'gio@example.com'], 'receipt');

        $invoiceService = new InvoiceService(
            $salesTaxServiceMock,
            $gatewayServiceMock,
            $emailServiceMock
        );

        $customer = ['name' => 'Gio', 'email' => 'gio@example.com'];
        $amount = 150.0;

        $invoiceService->process($customer, $amount);
    }
}