
<?php

namespace App\Command;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Créer le premier administrateur',
)]
class CreateAdminCommand
{
    public function __invoke(
        SymfonyStyle $io,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): int {

        // Récupérer l'adresse email
        $email = $io->ask('Adresse email de l administrateur');

        // Vérifier que l'adresse email n'est pas vide
        if (empty($email)) {
            $io->error('L adresse email est obligatoire.');

            return Command::FAILURE;
        }

        // Vérifier si un administrateur existe déjà avec cet email
        $adminExiste = $entityManager->getRepository(Admin::class)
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

        // Hacher le mot de passe avant de l enregistrer
        $admin->setPassword(
            $passwordHasher->hashPassword($admin, $password)
        );

        // Attribuer le rôle administrateur
        $admin->setRoles(['ROLE_ADMIN']);

        // Enregistrer l administrateur en base de données
        $entityManager->persist($admin);
        $entityManager->flush();

        $io->success('Administrateur créé avec succès !');

        return Command::SUCCESS;
    }
}
