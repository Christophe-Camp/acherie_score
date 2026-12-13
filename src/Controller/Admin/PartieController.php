<?php

namespace App\Controller\Admin;

use App\Entity\Partie;
use App\Entity\Cible;
use App\Form\PartieType;
use App\Repository\PartieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PartieController extends AbstractController
{
    // Afficher la liste des parties
    #[Route('/admin/parties', name: 'admin_partie_index')]
    public function index(PartieRepository $partieRepository): Response
    {
        // Récupérer toutes les parties enregistrées en base de données
        $parties = $partieRepository->findAll();

        // Envoyer les parties au template Twig
        return $this->render('admin/partie/index.html.twig', [
            'parties' => $parties,
        ]);
    }

    // Créer une nouvelle partie
    #[Route('/admin/partie/create', name: 'admin_partie_new')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Création d'une nouvelle partie
        $partie = new Partie();

        // Création du formulaire associé à l'entité Partie
        $form = $this->createForm(PartieType::class, $partie);

        // Récupération et traitement des données envoyées
        $form->handleRequest($request);

        // Vérification de l'envoi et de la validité du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Définir automatiquement le statut
            $partie->setStatu('brouillon');

            // Générer un jeton de partage aléatoire
            $partie->setJetonDePartage(bin2hex(random_bytes(32)));

            // Enregistrer la date de création
            $partie->setCreatedAt(new \DateTimeImmutable());

            // Créer automatiquement les cibles de la partie
            for ($numero = 1; $numero <= $partie->getNombreDeCibles(); $numero++) {

                // Créer une nouvelle cible
                $cible = new Cible();

                // Définir son numéro
                $cible->setNumero($numero);

                // Associer la cible à la partie
                $partie->addCible($cible);

                // Préparer l'enregistrement de la cible
                $entityManager->persist($cible);
            }

            // Préparer l'enregistrement de la partie
            $entityManager->persist($partie);

            // Exécuter l'enregistrement
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La partie a bien été créée.');

            // Retourner à la liste des parties
            return $this->redirectToRoute('admin_partie_index');
        }

        // Afficher le formulaire
        return $this->render('admin/partie/new.html.twig', [
            'form' => $form,
        ]);
    }

    // Afficher les détails d'une partie
    #[Route('/admin/partie/{id}', name: 'admin_partie_show', requirements: ['id' => '\d+'])]
    public function show(Partie $partie): Response
    {
        // Envoyer la partie au template Twig
        return $this->render('admin/partie/show.html.twig', [
            'partie' => $partie,
        ]);
    }

    // Modifier une partie existante
    #[Route('/admin/partie/{id}/edit', name: 'admin_partie_edit', requirements: ['id' => '\d+'])]
    public function edit(
        Partie $partie,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Création du formulaire avec les données de la partie existante
        $form = $this->createForm(PartieType::class, $partie);

        // Récupération et traitement des données envoyées
        $form->handleRequest($request);

        // Vérification de l'envoi et de la validité du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrer la date de modification
            $partie->setUpdatedAt(new \DateTimeImmutable());

            // Enregistrer les modifications en base de données
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La partie a bien été modifiée.');

            // Retourner à la liste des parties
            return $this->redirectToRoute('admin_partie_index');
        }

        // Afficher le formulaire de modification
        return $this->render('admin/partie/edit.html.twig', [
            'form' => $form,
            'partie' => $partie,
        ]);
    }

    // Ouvrir une partie pour permettre aux archers de s'inscrire
    #[Route('/admin/partie/{id}/ouvrir', name: 'admin_partie_ouvrir', methods: ['POST'])]
    public function ouvrir(
        Partie $partie,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier le jeton de sécurité du formulaire
        if (!$this->isCsrfTokenValid('ouvrir' . $partie->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        // Vérifier que la partie est bien en brouillon
        if ($partie->getStatu() !== 'brouillon') {
            $this->addFlash('error', 'Cette partie ne peut pas être ouverte.');
            return $this->redirectToRoute('admin_partie_show', ['id' => $partie->getId()]);
        }

        // Changer le statut de la partie
        $partie->setStatu('ouverte');
        $partie->setUpdatedAt(new \DateTimeImmutable());

        // Enregistrer les modifications
        $entityManager->flush();

        $this->addFlash('success', 'La partie est maintenant ouverte aux inscriptions.');

        return $this->redirectToRoute('admin_partie_show', ['id' => $partie->getId()]);
    }

    // Démarrer une partie
    #[Route('/admin/partie/{id}/demarrer', name: 'admin_partie_demarrer', methods: ['POST'])]
    public function demarrer(
        Partie $partie,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier le jeton de sécurité du formulaire
        if (!$this->isCsrfTokenValid('demarrer' . $partie->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        // Vérifier que la partie est bien ouverte
        if ($partie->getStatu() !== 'ouverte') {
            $this->addFlash('error', 'Cette partie ne peut pas être démarrée.');
            return $this->redirectToRoute('admin_partie_show', ['id' => $partie->getId()]);
        }

        // Changer le statut de la partie
        $partie->setStatu('en_cours');
        $partie->setUpdatedAt(new \DateTimeImmutable());

        // Enregistrer les modifications
        $entityManager->flush();

        $this->addFlash('success', 'La partie a démarré.');

        return $this->redirectToRoute('admin_partie_show', ['id' => $partie->getId()]);
    }

    // Terminer une partie
    #[Route('/admin/partie/{id}/terminer', name: 'admin_partie_terminer', methods: ['POST'])]
    public function terminer(
        Partie $partie,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier le jeton de sécurité du formulaire
        if (!$this->isCsrfTokenValid('terminer' . $partie->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        // Vérifier que la partie est bien en cours
        if ($partie->getStatu() !== 'en_cours') {
            $this->addFlash('error', 'Cette partie ne peut pas être terminée.');
            return $this->redirectToRoute('admin_partie_show', ['id' => $partie->getId()]);
        }

        // Changer le statut de la partie
        $partie->setStatu('terminee');
        $partie->setUpdatedAt(new \DateTimeImmutable());

        // Enregistrer les modifications
        $entityManager->flush();

        $this->addFlash('success', 'La partie est terminée.');

        return $this->redirectToRoute('admin_partie_show', ['id' => $partie->getId()]);
    }

}
