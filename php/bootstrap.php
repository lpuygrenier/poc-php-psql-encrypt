<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Command\PocCommand;
use App\Doctrine\EncryptedStringType;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Tools\Setup;
use Symfony\Component\Console\Application;

// Register custom type
Type::addType('encrypted_string', EncryptedStringType::class);

// Create a simple Doctrine config
$config = Setup::createAnnotationMetadataConfiguration(
    [__DIR__ . '/src/Entity'],
    true,
    null,
    null,
    false
);

// Database configuration
$connection = DriverManager::getConnection([
    'driver' => 'pdo_pgsql',
    'host' => 'localhost',
    'port' => 5432,
    'dbname' => 'pocdb',
    'user' => 'pocdb',
    'password' => '',
]);

// Create EntityManager
$entityManager = EntityManager::create($connection, $config);

// Create console application
$application = new Application();

// Add command
$command = new PocCommand($entityManager, $connection);
$application->add($command);

// Run
$application->run();