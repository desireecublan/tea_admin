<?php

namespace App\Command;

use App\Entity\Stocks;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:update-stock-status',
    description: 'Update stock statuses based on quantity and expiry date',
)]
class UpdateStockStatusCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $stocksRepository = $this->entityManager->getRepository(Stocks::class);
        $stocksRepository->updateStockStatuses();

        $io->success('Stock statuses updated successfully.');

        return Command::SUCCESS;
    }

    private function setAutomaticStatus(Stocks $stock): void
    {
        $now = new \DateTime();

        if ($stock->getExpiryDate() && $stock->getExpiryDate() < $now) {
            $stock->setStatus('Expired');
        } elseif ($stock->getQuantity() <= 0) {
            $stock->setStatus('Out of Stock');
        } elseif ($stock->getQuantity() <= 10) {
            $stock->setStatus('Low Stock');
        } else {
            $stock->setStatus('Available');
        }
    }
}
