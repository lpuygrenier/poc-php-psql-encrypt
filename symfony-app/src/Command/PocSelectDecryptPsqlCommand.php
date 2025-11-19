<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'poc:select-decrypt-psql',
    description: 'Select the POC record with the highest encrypted_value and decrypt in PostgreSQL',
)]
class PocSelectDecryptPsqlCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $start = microtime(true);
        $conn = $this->entityManager->getConnection();
        $stmt = $conn->prepare("SELECT id, value, pgp_sym_decrypt(encrypted_value, 'secret_key') as decrypted_value FROM poc ORDER BY encrypted_value DESC LIMIT 1");
        $result = $stmt->executeQuery();
        $row = $result->fetchAssociative();
        $end = microtime(true);

        $output->writeln('Query time: ' . ($end - $start) . ' seconds');

        if ($row) {
            $output->writeln('ID: ' . $row['id']);
            $output->writeln('Value: ' . $row['value']);
            $output->writeln('Decrypted Value: ' . $row['decrypted_value']);
        } else {
            $output->writeln('No records found');
        }

        return Command::SUCCESS;
    }
}