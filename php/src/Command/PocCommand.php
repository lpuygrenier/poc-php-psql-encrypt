<?php

namespace App\Command;

use App\Entity\PocPhp;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class PocCommand extends Command
{
    protected static $defaultName = 'poc:run';

    private $entityManager;
    private $connection;

    public function __construct(EntityManagerInterface $entityManager, Connection $connection)
    {
        $this->entityManager = $entityManager;
        $this->connection = $connection;
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->insert200kPocPhp($output);

        $this->performDoctrineQuery($output);
        // $this->performRawQuery($output);
        // $this->performRawDecryptQuery($output);

        return 0;
    }

    private function performDoctrineQuery(OutputInterface $output): void
    {
        // Query 3: Doctrine query
        $start3 = microtime(true);
        $pocs = $this->entityManager->getRepository(PocPhp::class)->findAll();
        usort($pocs, fn(PocPhp $a, PocPhp $b) => strcmp($b->getEncryptedValue(), $a->getEncryptedValue()));
        $end3 = microtime(true);
        $output->writeln('Query 3 time: ' . (($end3 - $start3) * 1000) . ' ms');

        $poc = $pocs[0] ?? null;
        if ($poc) {
            $output->writeln('ID: ' . $poc->getId());
            $output->writeln('Value: ' . $poc->getValue());
            $output->writeln('Decrypted Value: ' . $poc->getEncryptedValue()); // Now decrypted automatically
        }
    }

    private function performRawQuery(OutputInterface $output): void
    {
        // Query 1: Raw select
        $start1 = microtime(true);
        $stmt = $this->connection->prepare('SELECT id, value, encrypted_value FROM poc ORDER BY encrypted_value DESC');
        $result = $stmt->executeQuery();
        $results1 = $result->fetchAllAssociative();
        $end1 = microtime(true);
        $output->writeln('Query 1 time: ' . (($end1 - $start1) * 1000) . ' ms');
        if (!empty($results1)) {
            $row = $results1[0];
            $output->writeln('ID: ' . $row['id']);
            $output->writeln('Value: ' . $row['value']);
            $output->writeln('Encrypted Value: ' . bin2hex($row['encrypted_value']));
        }
    }

    private function performRawDecryptQuery(OutputInterface $output): void
    {
        // Query 2: Raw select with decrypt
        $start2 = microtime(true);
        $stmt = $this->connection->prepare("SELECT id, value, pgp_sym_decrypt(encrypted_value, 'secret_key') FROM poc ORDER BY encrypted_value DESC LIMIT 1");
        $result = $stmt->executeQuery();
        $results2 = $result->fetchAllAssociative();
        $end2 = microtime(true);
        $output->writeln('Query 2 time: ' . (($end2 - $start2) * 1000) . ' ms');
        if (!empty($results2)) {
            $row = $results2[0];
            $output->writeln('ID: ' . $row['id']);
            $output->writeln('Value: ' . $row['value']);
            $output->writeln('Decrypted Value: ' . $row['pgp_sym_decrypt']);
        }
    }

    private function generateValue(int $i): string
    {
        $c1 = chr(ord('a') + ($i / (26 * 26 * 26)) % 26);
        $c2 = chr(ord('a') + ($i / (26 * 26)) % 26);
        $c3 = chr(ord('a') + ($i / 26) % 26);
        $c4 = chr(ord('a') + $i % 26);
        return $c1 . $c2 . $c3 . $c4;
    }

    private function insert200kPocPhp(OutputInterface $output): void
    {
        $start = microtime(true);
        $this->entityManager->beginTransaction();
        for ($i = 0; $i < 200000; $i++) {
            $poc = new PocPhp();
            $value = $this->generateValue($i);
            $poc->setValue($value);
            $poc->setEncryptedValue($value);
            $this->entityManager->persist($poc);
            if ($i % 1000 === 0) {
                $this->entityManager->flush();
                $this->entityManager->clear();
            }
        }
        $this->entityManager->flush();
        $this->entityManager->commit();
        $end = microtime(true);
        $output->writeln('Insert time: ' . (($end - $start) * 1000) . ' ms');
    }
}