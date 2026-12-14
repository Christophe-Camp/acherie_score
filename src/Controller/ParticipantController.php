<?php

namespace App\Controller;

use App\Entity\Participant;
use App\Form\ParticipantType;
use App\Repository\PartieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ParticipantController extends AbstractController
{
    // Afficher la page publique d'une partie
    #[Route('/partie/{jeton}', name: 'app_participant_partie')]
    public function index(
        string $jeton,
        PartieRepository $partieRepository
    ): Response {

        // Rechercher la partie grâce à son jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        // Vérifier que la partie existe
        if (!$partie) {
            throw $this->createNotFoundException(
                'Cette partie n’existe pas.'
            );
        }

        // Afficher la page publique de la partie
        return $this->render('participant/index.html.twig', [
            'partie' => $partie,
        ]);
    }

    // Inscrire un participant à une partie
    #[Route('/partie/{jeton}/inscription', name: 'app_participant_inscription')]
    public function inscription(
        string $jeton,
        PartieRepository $partieRepository,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        // Rechercher la partie grâce à son jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        // Vérifier que la partie existe
        if (!$partie) {
            throw $this->createNotFoundException(
                'Cette partie n’existe pas.'
            );
        }
        // Vérifier que les inscriptions sont encore ouvertes
        if ($partie->getStatu() !== 'ouverte') {
            throw $this->createAccessDeniedException(
                'Les inscriptions à cette partie sont fermées.'
            );
        }

        // Créer un nouveau participant
        $participant = new Participant();

        // Créer le formulaire
        $form = $this->createForm(ParticipantType::class, $participant);

        // Récupérer les données envoyées
        $form->handleRequest($request);

        // Vérifier si le formulaire est envoyé et valide
        if ($form->isSubmitted() && $form->isValid()) {

            // Associer le participant à la partie
            $participant->setPartie($partie);

            // Définir le statut du participant
            $participant->setStatu('actif');

            // Définir la date de création
            $participant->setCreatedAt(new \DateTimeImmutable());

            // Enregistrer le participant
            $entityManager->persist($participant);
            $entityManager->flush();

            // Afficher un message de confirmation
            $this->addFlash('success', 'Votre inscription est enregistrée.');

            // Retourner sur la page publique
            return $this->redirectToRoute('app_participant_partie', [
                'jeton' => $partie->getJetonDePartage(),
            ]);
        }

        // Afficher le formulaire
        return $this->render('participant/inscription.html.twig', [
            'form' => $form,
            'partie' => $partie,
        ]);
    }
}
