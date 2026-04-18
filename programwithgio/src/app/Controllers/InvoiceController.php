<?php

declare(strict_types=1);

namespace App\Controllers;

use App\View;
use App\Attributes\Get;
use App\Models\Invoice;
use App\Enums\InvoiceStatus;
use Illuminate\Support\Carbon;

date_default_timezone_set('Africa/Maputo');

class InvoiceController
{
    #[Get('/invoices')]
    public function index(): View
    {
        $invoices = Invoice::query()
            ->where('status', InvoiceStatus::Paid)
            ->get()
            ->toArray();

        return View::make('invoices/index', [
            'invoices' => $invoices,
        ]);
    }

    #[Get('/invoices/new')]
    public function create(): void
    {
        $invoice = new Invoice();
        $invoice->invoice_number = 5;
        $invoice->amount = 28;
        $invoice->status = InvoiceStatus::Pending;
        
        $invoice->due_date = (new Carbon())->addDays();

        // Garante que due_date existe e está no fuso horário de Maputo
        if (!$invoice->due_date) {
            $invoice->due_date = new \DateTimeImmutable('now', new \DateTimeZone('Africa/Maputo'));
        }

        $invoice->save();

        // Exibe já convertido para Maputo
        echo $invoice->id . ', ' . $invoice->due_date->setTimezone(new \DateTimeZone('Africa/Maputo'))->format('d/m/Y H:i:s');
    }
}