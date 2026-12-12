<?php

namespace App\Command;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Créer le premier administrateur',
)]
class CreateAdminCommand extends Command
{
    // Dépendances nécessaires à la commande
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;

    // Initialisation des dépendances
    public function __construct(
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ) {
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;

        parent::__construct();
    }

    // Exécution de la commande
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {

        $io = new SymfonyStyle($input, $output);

        // Récupérer l'adresse email
        $email = $io->ask('Adresse email de l administrateur');

        // Vérifier que l'adresse email n'est pas vide
        if (empty($email)) {
            $io->error('L adresse email est obligatoire.');

            return Command::FAILURE;
        }

        // Vérifier si un administrateur existe déjà avec cet email
        $adminExiste = $this->entityManager
            ->getRepository(Admin::class)
            ->findOneBy(['email' => $email]);

        if ($adminExiste) {
            $io->error('Un administrateur utilise déjà cette adresse email.');

            return Command::FAILURE;
        }

        // Demander le mot de passe sans afficher les caractères saisis
        $question = new Question('Mot de passe : ');
        $question->setHidden(true);
        $question->setHiddenFallback(false);

        $password = $io->askQuestion($question);

        // Vérifier que le mot de passe n'est pas vide
        if (empty($password)) {
            $io->error('Le mot de passe est obligatoire.');

            return Command::FAILURE;
        }

        // Créer un nouvel administrateur
        $admin = new Admin();

        $admin->setEmail($email);

        // Hacher le mot de passe avant de l'enregistrer
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, $password)
        );

        // Attribuer le rôle administrateur
        $admin->setRoles(['ROLE_ADMIN']);

        // Enregistrer l'administrateur en base de données
        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success('Administrateur créé avec succès !');

        return Command::SUCCESS;
    }
}
