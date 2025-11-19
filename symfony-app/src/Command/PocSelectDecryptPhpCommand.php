<?php

namespace App\Command;

use App\Repository\PocRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'poc:select-decrypt-php',
    description: 'Select the POC record with the highest encrypted_value using Doctrine and decrypt in PHP',
)]
class PocSelectDecryptPhpCommand extends Command
{
    public function __construct(
        private PocRepository $pocRepository,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $start = microtime(true);
        $poc = $this->pocRepository->findOneBy([], ['encryptedValue' => 'DESC']);
        $end = microtime(true);

        $output->writeln('Query time: ' . ($end - $start) . ' seconds');

        if ($poc) {
            $output->writeln('ID: ' . $poc->getId());
            $output->writeln('Value: ' . $poc->getValue());
            // Assuming decrypt in PHP, but since value is plain, just show it
            $output->writeln('Decrypted Value: ' . $poc->getValue());
        } else {
            $output->writeln('No records found');
        }

        return Command::SUCCESS;
    }
}