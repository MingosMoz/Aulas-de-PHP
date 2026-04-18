<?php

require_once __DIR__ . '/AnotherInterface.php';
require_once __DIR__ . '/SomeAnotherInterface.php';
require_once __DIR__ . '/DebtCollector.php';
require_once __DIR__ . '/CollectionAgency.php';
require_once __DIR__ . '/DebtCollectionService.php';
require_once __DIR__ . '/Rocky.php'; // ✅ Certifique-se de incluir a classe Rocky

use App\CollectionAgency;
use App\DebtCollectionService;
use App\Rocky;

// Instancia o serviço de cobrança
$service = new DebtCollectionService();

// Executa a cobrança usando o cobrador Rocky
echo $service->collectDebt(new Rocky()) . PHP_EOL;