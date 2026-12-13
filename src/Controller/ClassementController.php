<?php

namespace App\Controller;

use App\Repository\PartieRepository;
use App\Repository\ScoreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ClassementController extends AbstractController
{
    // Afficher le classement général provisoire d'une partie
    #[Route('/partie/{jeton}/classement', name: 'app_classement', methods: ['GET'])]
    public function index(
        string $jeton,
        PartieRepository $partieRepository,
        ScoreRepository $scoreRepository
    ): Response {

        // Récupérer la partie grâce à son jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton
        ]);

        // Vérifier que la partie existe
        if (!$partie) {
            throw $this->createNotFoundException('Cette partie n’existe pas.');
        }

        // Le classement provisoire est disponible uniquement pendant la partie
        if ($partie->getStatu() !== 'en_cours') {
            throw $this->createAccessDeniedException(
                'Le classement provisoire est disponible uniquement pendant une partie en cours.'
            );
        }

        // Récupérer les participants et leurs scores
        $classement = $scoreRepository->findClassementParPartie($partie);

        // Attribuer les rangs en tenant compte des égalités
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

        return $this->render('classement/index.html.twig', [
            'partie' => $partie,
            'classement' => $classement,
        ]);
    }
}
