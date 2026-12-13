<?php

namespace App\Controller\Admin;

use App\Entity\GrilleDeNotation;
use App\Entity\ValeurDeNotation;
use App\Form\ValeurDeNotationType;
use App\Repository\ValeurDeNotationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ValeurDeNotationController extends AbstractController
{
    // Afficher les valeurs de notation d'une grille
    #[Route('/admin/grille/{id}/notations', name: 'admin_valeur_notation_index', requirements: ['id' => '\d+'])]
    
    public function index(
        GrilleDeNotation $grille,
        ValeurDeNotationRepository $valeurDeNotationRepository
    ): Response {

        // Récupérer les valeurs dans l'ordre d'affichage
        $valeurs = $valeurDeNotationRepository->findBy(
            ['grilleDeNotation' => $grille],
            ['ordreAffichage' => 'ASC']
        );

        // Envoyer les valeurs et la grille au template Twig
        return $this->render('admin/valeur_de_notation/index.html.twig', [
            'grille' => $grille,
            'valeurs' => $valeurs,
        ]);
    }


    // Ajouter une valeur de notation à une grille
    #[Route('/admin/grille/{id}/notation/create', name: 'admin_valeur_notation_new', requirements: ['id' => '\d+'])]
    public function new(
        GrilleDeNotation $grille,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Création d'une nouvelle valeur de notation
        $valeur = new ValeurDeNotation();

        // Création du formulaire associé à l'entité
        $form = $this->createForm(ValeurDeNotationType::class, $valeur);

        // Récupération et traitement des données envoyées
        $form->handleRequest($request);

        // Vérification de l'envoi et de la validité du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Associer la valeur à la grille
            $valeur->setGrilleDeNotation($grille);

            // Enregistrer la date de création
            $valeur->setCreatedAt(new \DateTimeImmutable());

            // Préparer l'enregistrement
            $entityManager->persist($valeur);

            // Exécuter l'enregistrement
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La valeur de notation a bien été ajoutée.');

            // Retourner à la liste des valeurs
            return $this->redirectToRoute('admin_valeur_notation_index', [
                'id' => $grille->getId(),
            ]);
        }

        // Afficher le formulaire
        return $this->render('admin/valeur_de_notation/new.html.twig', [
            'form' => $form,
            'grille' => $grille,
        ]);
    }

    // Modifier une valeur de notation
    #[Route('/admin/notation/{id}/edit', name: 'admin_valeur_notation_edit', requirements: ['id' => '\d+'])]
    public function edit(
        ValeurDeNotation $valeur,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Récupérer la grille associée à la valeur
        $grille = $valeur->getGrilleDeNotation();

        // Créer le formulaire avec les données existantes
        $form = $this->createForm(ValeurDeNotationType::class, $valeur);

        // Récupérer et traiter les données envoyées
        $form->handleRequest($request);

        // Vérifier si le formulaire est envoyé et valide
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrer les modifications
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La valeur de notation a bien été modifiée.');

            // Retourner à la liste des valeurs
            return $this->redirectToRoute('admin_valeur_notation_index', [
                'id' => $grille->getId(),
            ]);
        }

        // Afficher le formulaire de modification
        return $this->render('admin/valeur_de_notation/edit.html.twig', [
            'form' => $form,
            'valeur' => $valeur,
            'grille' => $grille,
        ]);
    }

    // Supprimer une valeur de notation
    #[Route('/admin/notation/{id}/delete', name: 'admin_valeur_notation_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(
        ValeurDeNotation $valeur,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Récupérer la grille associée à la valeur
        $grille = $valeur->getGrilleDeNotation();

        // Vérifier le jeton CSRF avant la suppression
        if ($this->isCsrfTokenValid(
            'delete' . $valeur->getId(),
            $request->request->get('_token')
        )) {
            // Supprimer la valeur de notation
            $entityManager->remove($valeur);
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La valeur de notation a bien été supprimée.');
        }

        // Retourner à la liste des valeurs
        return $this->redirectToRoute('admin_valeur_notation_index', [
            'id' => $grille->getId(),
        ]);
    }
}
