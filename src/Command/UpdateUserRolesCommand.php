<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:update-user-roles',
    description: 'Initialize roles for existing users',
)]
class UpdateUserRolesCommand extends Command
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $connection = $this->entityManager->getConnection();
        
        // First, add the roles column if it doesn't exist
        try {
            $connection->executeStatement('
                ALTER TABLE user 
                ADD COLUMN roles JSON NULL,
                ALTER COLUMN roles SET DEFAULT \'["ROLE_USER"]\'
            ');
            $io->success('Added roles column to user table');
        } catch (\Exception $e) {
            $io->note('Roles column might already exist: ' . $e->getMessage());
        }

        // Update all existing users to have ROLE_USER
        try {
            $connection->executeStatement('
                UPDATE user 
                SET roles = \'["ROLE_USER"]\' 
                WHERE roles IS NULL OR roles = \'[]\'
            ');
            $io->success('Updated existing users with ROLE_USER');
        } catch (\Exception $e) {
            $io->error('Error updating user roles: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
