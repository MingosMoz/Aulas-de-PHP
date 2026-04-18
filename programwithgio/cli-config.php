<?php

declare(strict_types=1);

require 'vendor/autoload.php';

use Doctrine\Migrations\Configuration\Migration\PhpFile;
use Doctrine\Migrations\DependencyFactory;
use Doctrine\Migrations\Configuration\EntityManager\ExistingEntityManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup; // Novo em ORM 3.x
use Doctrine\DBAL\DriverManager;

$paths = [__DIR__ . '/app/Entity'];
$isDevMode = true;
$params = [
    'host'     => 'db',
    'port'     => 3306,
    'user'     => 'root',
    'password' => 'root',
    'dbname'   => 'programwithgio',
    'driver'   => 'pdo_mysql',
];



// ORMSetup substitui o antigo Tools\Setup
$config = ORMSetup::createAttributeMetadataConfiguration($paths, $isDevMode);

$connection = DriverManager::getConnection($params);
$entityManager = new EntityManager($connection, $config);

$migrationsConfig = new PhpFile(__DIR__ . '/migrations.php');

return DependencyFactory::fromEntityManager($migrationsConfig, new ExistingEntityManager($entityManager));