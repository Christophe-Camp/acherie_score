<?php

namespace App\Controller\Admin;

use App\Entity\Partie;
use App\Entity\ValeurDeNotation;
use App\Form\ValeurDeNotationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ValeurDeNotationController extends AbstractController
{
    // Afficher les valeurs de notation d'une partie
    #[Route('/admin/partie/{id}/notations', name: 'admin_valeur_notation_index', requirements: ['id' => '\d+'])]
    public function index(Partie $partie): Response
    {
        // Récupérer les valeurs de notation associées à cette partie
        $valeurs = $partie->getValeurDeNotations();

        // Envoyer les valeurs au template Twig
        return $this->render('admin/valeur_de_notation/index.html.twig', [
            'partie' => $partie,
            'valeurs' => $valeurs,
        ]);
    }

    // Ajouter une valeur de notation à une partie
    #[Route('/admin/partie/{id}/notation/create', name: 'admin_valeur_notation_new', requirements: ['id' => '\d+'])]
    public function new(
        Partie $partie,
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

            // Associer la valeur de notation à la partie
            $valeur->setPartie($partie);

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
                'id' => $partie->getId(),
            ]);
        }

        // Afficher le formulaire
        return $this->render('admin/valeur_de_notation/new.html.twig', [
            'form' => $form,
            'partie' => $partie,
        ]);
    }

    // Modifier une valeur de notation
    #[Route('/admin/notation/{id}/edit', name: 'admin_valeur_notation_edit', requirements: ['id' => '\d+'])]
    public function edit(
        ValeurDeNotation $valeur,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Récupérer la partie associée à la valeur
        $partie = $valeur->getPartie();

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
                'id' => $partie->getId(),
            ]);
        }

        // Afficher le formulaire de modification
        return $this->render('admin/valeur_de_notation/edit.html.twig', [
            'form' => $form,
            'valeur' => $valeur,
            'partie' => $partie,
        ]);
    }

    // Supprimer une valeur de notation
    #[Route('/admin/notation/{id}/delete', name: 'admin_valeur_notation_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(
        ValeurDeNotation $valeur,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Récupérer la partie associée à la valeur
        $partie = $valeur->getPartie();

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
            'id' => $partie->getId(),
        ]);
    }
}
