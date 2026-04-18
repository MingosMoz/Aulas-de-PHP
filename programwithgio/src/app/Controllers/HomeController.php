<?php

declare(strict_types=1);


namespace App\Controllers;

use App\View;
use App\Services\InvoiceService;
use App\Attributes\Route;

class HomeController
{
    public function __construct(private InvoiceService $invoiceService) {}

    #[Route('/')]
    public function index(): View
    {
        $this->invoiceService->process([], 25);

        return View::make('index');
    }

    #[Route('/', 'post')]
    public function store()
    {

    }

     #[Route('/', 'put')]
    public function update()
    {

    }

    // Se quiser reativar os métodos abaixo, é só descomentar

    // public function download(): void
    // {
    //     header('Content-Type: application/pdf');
    //     header('Content-Disposition: attachment; filename="myfile.pdf"');
    //     readfile(STORAGE_PATH . '/receipt 10-31-2025.pdf');
    // }

    // public function upload(): void
    // {
    //     $filePath = STORAGE_PATH . '/' . basename($_FILES['receipt']['name']);
    //     move_uploaded_file($_FILES['receipt']['tmp_name'], $filePath);
    //     header('Location: /');
    //     exit;
    // }
}