<?php
declare(strict_types=1);

use App\Entity\Invoice;
use App\Entity\InvoiceItem;
use App\Entity\User;
use App\Enums\InvoiceStatus;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\DBAL\DriverManager;
use Dotenv\Dotenv;

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
$dotenv->load();

$items = [
    ['Item 1', 15, 1.5],
    ['Item 2', 7, 2.5],
    ['Item 3', 4, 3.75]
];

$params = [
    'dbname'   => $_ENV['DB_DATABASE'],
    'user'     => $_ENV['DB_USER'],
    'password' => $_ENV['DB_PASS'],
    'host'     => $_ENV['DB_HOST'],
    'port'     => $_ENV['DB_PORT'],
    'driver'   => 'pdo_mysql',
];

$config = ORMSetup::createAttributeMetadataConfiguration(
    [dirname(__DIR__) . '/Entity'],
    true
);

$connection = DriverManager::getConnection($params);
$entityManager = new EntityManager($connection, $config);

$user = $entityManager->find(User::class, 1);

$invoice = (new Invoice())
    ->setAmount(45)
    ->setInvoiceNumber('1')
    ->setStatus(InvoiceStatus::Pending)
    ->setCreatedAt(new DateTimeImmutable())
    ->setUser($user);

foreach ($items as [$description, $quantity, $unitPrice]) {
    $item = (new InvoiceItem())
        ->setDescription($description)
        ->setQuantity($quantity)
        ->setUnitPrice($unitPrice);

    $invoice->addItem($item);
}

try {
    $entityManager->persist($invoice);
    $entityManager->flush();

    echo "Invoice saved successfully!\n";
} catch (Throwable $e) {
    echo "Persist/Flush failed:\n";
    echo "Exception: " . $e->getMessage() . "\n";
    $prev = $e->getPrevious();
    if ($prev) {
        echo "Previous: " . $prev->getMessage() . "\n";
    }
    echo $e->getTraceAsString() . "\n";
}

// ✅ Consulta sempre executada
$queryBuilder = $entityManager->createQueryBuilder();

$query = $queryBuilder
    ->select('i')
    ->from(Invoice::class, 'i')
    ->where('i.amount > :amount')
    ->setParameter('amount', 0.000136)
    ->orderBy('i.createdAt', 'DESC')
    ->setMaxResults(10) // limita resultados para evitar dump infinito
    ->getQuery();

$invoices = $query->getResult();

/** @var Invoice $inv */
foreach ($invoices as $inv) {
    echo "Invoice ID: " . $inv->getId()
        . ", Amount: " . $inv->getAmount()
        . ", Created At: " . $inv->getCreatedAt()->format('Y-m-d H:i:s') . "\n";
}

// 🔧 Dump seguro em JSON (evita ciclos infinitos)
echo json_encode(
    array_map(fn(Invoice $inv) => [
        'id'        => $inv->getId(),
        'amount'    => $inv->getAmount(),
        'createdAt' => $inv->getCreatedAt()->format('Y-m-d H:i:s'),
    ], $invoices),
    JSON_PRETTY_PRINT
) . "\n";