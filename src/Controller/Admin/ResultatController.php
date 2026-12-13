<?php

namespace App\Controller\Admin;

use App\Entity\Partie;
use App\Repository\PartieRepository;
use App\Repository\ScoreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class ResultatController extends AbstractController
{
    // Afficher les résultats définitifs d'une partie
    #[Route('/partie/{id}/resultats', name: 'admin_partie_resultats', methods: ['GET'])]
    public function index(
        Partie $partie,
        ScoreRepository $scoreRepository
    ): Response {

        // Vérifier que la partie est terminée
        if ($partie->getStatu() !== 'terminee') {
            throw $this->createAccessDeniedException(
                'Les résultats définitifs sont disponibles uniquement lorsque la partie est terminée.'
            );
        }

        // Récupérer tous les participants, y compris les participants retirés
        $participants = $scoreRepository->findResultatsFinauxParPartie($partie);

        // Préparer les sept classements
        $classements = [
            'general' => $participants,

            'adultes' => array_filter($participants, fn($p) => $p['categorie'] === 'adulte'),

            'enfants' => array_filter($participants, fn($p) => $p['categorie'] === 'enfant'),

            'hommes' => array_filter(
                $participants,
                fn($p) => $p['categorie'] === 'adulte' && $p['sex'] === 'homme'
            ),

            'femmes' => array_filter(
                $participants,
                fn($p) => $p['categorie'] === 'adulte' && $p['sex'] === 'femme'
            ),

            'garcons' => array_filter(
                $participants,
                fn($p) => $p['categorie'] === 'enfant' && $p['sex'] === 'homme'
            ),

            'filles' => array_filter(
                $participants,
                fn($p) => $p['categorie'] === 'enfant' && $p['sex'] === 'femme'
            ),
        ];

        // Calculer les rangs dans chaque classement
        foreach ($classements as &$classement) {

            $rang = 0;
            $position = 0;
            $precedentPoints = null;

            foreach ($classement as &$participant) {

                $position++;

                $points = (int) $participant['totalPoints'];

                if ($precedentPoints === null || $points !== $precedentPoints) {
                    $rang = $position;
                }

                $participant['rang'] = $rang;

                $precedentPoints = $points;
            }

            unset($participant);
        }

        unset($classement);

        return $this->render('admin/resultat/index.html.twig', [
            'partie' => $partie,
            'classements' => $classements,
        ]);
    }


    // Afficher le détail des résultats d'un participant
    #[Route(
        '/partie/{id}/resultats/participant/{participantId}',
        name: 'admin_partie_resultats_participant',
        methods: ['GET']
    )]
    public function detail(
        Partie $partie,
        int $participantId,
        \App\Repository\ParticipantRepository $participantRepository,
        ScoreRepository $scoreRepository
    ): Response {

        // Vérifier que la partie est terminée
        if ($partie->getStatu() !== 'terminee') {
            throw $this->createAccessDeniedException(
                'Les résultats sont disponibles uniquement lorsque la partie est terminée.'
            );
        }

        // Récupérer le participant appartenant à cette partie
        $participant = $participantRepository->findOneBy([
            'id' => $participantId,
            'partie' => $partie
        ]);

        if (!$participant) {
            throw $this->createNotFoundException(
                'Ce participant n’existe pas dans cette partie.'
            );
        }

        // Récupérer le détail de ses scores
        $details = $scoreRepository->findDetailsParParticipant($participant);

        // Préparer les scores regroupés par cible
        $detailsParCible = [];

        // Initialiser le total général
        $totalPoints = 0;

        foreach ($details as $score) {

            // Récupérer le numéro de la cible
            $numeroCible = $score['numeroCible'];

            // Créer le groupe de la cible s'il n'existe pas encore
            if (!isset($detailsParCible[$numeroCible])) {
                $detailsParCible[$numeroCible] = [
                    'scores' => [],
                    'total' => 0
                ];
            }

            // Ajouter le score dans sa cible
            $detailsParCible[$numeroCible]['scores'][] = $score;

            // Ajouter les points au total de cette cible
            $detailsParCible[$numeroCible]['total'] += (int) $score['points'];

            // Ajouter les points au total général
            $totalPoints += (int) $score['points'];
        }

        return $this->render('admin/resultat/detail.html.twig', [
            'partie' => $partie,
            'participant' => $participant,
            'detailsParCible' => $detailsParCible,
            'totalPoints' => $totalPoints,
        ]);
    }
}
