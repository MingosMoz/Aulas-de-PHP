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

// ⚡ Carregar o utilizador existente (exemplo: id=1)
$user = $entityManager->find(User::class, 1);

$invoice = (new Invoice())
    ->setAmount(45)
    ->setInvoiceNumber('1')
    ->setStatus(InvoiceStatus::Pending)
    ->setCreatedAt(new DateTimeImmutable())
    ->setUser($user);   // ✅ obrigatório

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