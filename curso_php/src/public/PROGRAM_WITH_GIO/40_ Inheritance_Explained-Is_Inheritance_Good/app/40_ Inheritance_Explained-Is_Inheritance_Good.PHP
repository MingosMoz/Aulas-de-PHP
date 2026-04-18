<?php

use App\Toaster; // Importa a classe Toaster do namespace App

// Carrega o autoloader do Composer para permitir uso de classes com PSR-4
// require_once __DIR__ . '/vendor/autoload.php'; // Caminho alternativo comentado
require_once __DIR__ . '/../vendor/autoload.php'; // Caminho correto para o autoload

// Instancia a torradeira
$toaster = new Toaster();

// Adiciona três fatias de pão
$toaster->addSlice('Bread');
$toaster->addSlice('Bread');
$toaster->addSlice('Bread'); // Esta terceira fatia será ignorada se o limite for 2

// Inicia o processo de torra
$toaster->toast();