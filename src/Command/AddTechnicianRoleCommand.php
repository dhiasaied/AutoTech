<?php

namespace App\Command;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:add-technician-role',
    description: 'Add ROLE_TECHNICIAN to a user',
)]
class AddTechnicianRoleCommand extends Command
{
    private $userRepository;
    private $entityManager;

    public function __construct(UserRepository $userRepository, EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
        $this->entityManager = $entityManager;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'Email of the user to promote to technician');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            $io->error(sprintf('User with email "%s" not found.', $email));
            return Command::FAILURE;
        }

        // Get current roles or initialize with ROLE_USER
        $roles = $user->getRoles();
        
        if (in_array('ROLE_TECHNICIAN', $roles)) {
            $io->warning(sprintf('User "%s" already has ROLE_TECHNICIAN.', $email));
            return Command::SUCCESS;
        }

        // Add ROLE_TECHNICIAN while preserving existing roles
        $roles[] = 'ROLE_TECHNICIAN';
        $user->setRoles(array_unique($roles));
        
        try {
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $io->success(sprintf('ROLE_TECHNICIAN has been added to user "%s".', $email));
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Error updating user roles: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
