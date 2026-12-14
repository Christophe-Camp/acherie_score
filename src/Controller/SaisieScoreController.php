<?php

namespace App\Controller;

use App\Entity\Score;
use App\Entity\Cible;
use App\Entity\Partie;
use App\Entity\Participant;
use App\Entity\ValeurDeNotation;
use App\Repository\PartieRepository;
use App\Repository\ParticipantRepository;
use App\Repository\ScoreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SaisieScoreController extends AbstractController
{
    // Afficher la liste des participants d'une partie
    #[Route('/partie/{jeton}/participants', name: 'app_saisie_score')]
    public function index(
        string $jeton,
        PartieRepository $partieRepository,
        ParticipantRepository $participantRepository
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

        // Vérifier que la partie est en cours
        if ($partie->getStatu() !== 'en_cours') {
            throw $this->createAccessDeniedException(
                'La saisie des scores n’est pas disponible.'
            );
        }

        // Récupérer uniquement les participants actifs de cette partie
        $participants = $participantRepository->findBy(
            [
                'partie' => $partie,
                'statu' => 'actif',
            ],
            ['prenom' => 'ASC']
        );

        // Afficher la liste des participants
        return $this->render('saisie_score/index.html.twig', [
            'partie' => $partie,
            'participants' => $participants,
        ]);
    }


    // Afficher la feuille de scores d'un participant
    #[Route(
        '/partie/{jeton}/participant/{participantId}/scores',
        name: 'app_saisie_score_participant',
        requirements: ['participantId' => '\d+']
    )]
    public function participant(
        string $jeton,
        int $participantId,
        PartieRepository $partieRepository,
        ParticipantRepository $participantRepository,
        ScoreRepository $scoreRepository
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

        // Vérifier que la partie est en cours
        if ($partie->getStatu() !== 'en_cours') {
            throw $this->createAccessDeniedException(
                'La saisie des scores n’est pas disponible.'
            );
        }

        // Rechercher le participant dans cette partie
        // et vérifier qu'il est toujours actif
        $participant = $participantRepository->findOneBy([
            'id' => $participantId,
            'partie' => $partie,
            'statu' => 'actif',
        ]);

        // Vérifier que le participant existe et est actif
        if (!$participant) {
            throw $this->createNotFoundException(
                'Ce participant n’existe pas ou a été retiré de la partie.'
            );
        }

        // Récupérer les cibles dans l'ordre de passage du participant
        $ciblesDansOrdre = $this->getCiblesDansOrdre(
            $partie,
            $participant
        );

        // Récupérer le nombre de cibles déjà validées
        $nombreCiblesValidees = $participant->getNombreCiblesValidees();

        // Vérifier si toutes les cibles ont été validées
        if ($nombreCiblesValidees >= count($ciblesDansOrdre)) {

            return $this->render('saisie_score/terminee.html.twig', [
                'partie' => $partie,
                'participant' => $participant,
            ]);
        }

        // Récupérer la cible correspondant à la progression du participant
        $cibleActuelle = $ciblesDansOrdre[$nombreCiblesValidees];

        // Récupérer les scores déjà enregistrés pour cette cible
        $scores = $scoreRepository->findBy([
            'participant' => $participant,
            'cible' => $cibleActuelle,
        ]);

        // Organiser les scores par numéro de flèche
        $scoresParFleche = [];

        foreach ($scores as $score) {
            $scoresParFleche[$score->getNumeroFleche()] = $score;
        }

        // Vérifier si toutes les flèches ont été enregistrées
        $toutesFlechesSaisies = true;

        for (
            $numeroFleche = 1;
            $numeroFleche <= $partie->getFlechesParCible();
            $numeroFleche++
        ) {
            if (!isset($scoresParFleche[$numeroFleche])) {
                $toutesFlechesSaisies = false;
                break;
            }
        }

        // Préparer le tableau des valeurs de notation
        $valeursNotation = [];

        // Vérifier si une grille est attribuée à la cible
        if ($cibleActuelle->getGrilleDeNotation()) {

            // Récupérer les valeurs de notation de cette grille
            $valeursNotation = $cibleActuelle
                ->getGrilleDeNotation()
                ->getValeurDeNotations()
                ->toArray();

            // Classer les valeurs selon leur ordre d'affichage
            usort($valeursNotation, function ($a, $b) {
                return $a->getOrdreAffichage() <=> $b->getOrdreAffichage();
            });
        }

        // Afficher la feuille individuelle du participant
        return $this->render('saisie_score/participant.html.twig', [
            'partie' => $partie,
            'participant' => $participant,
            'cibleActuelle' => $cibleActuelle,
            'valeursNotation' => $valeursNotation,
            'scoresParFleche' => $scoresParFleche,
            'toutesFlechesSaisies' => $toutesFlechesSaisies,
        ]);
    }


    // Enregistrer le score d'une flèche
    #[Route(
        '/partie/{jeton}/participant/{participantId}/score/enregistrer',
        name: 'app_saisie_score_enregistrer',
        methods: ['POST'],
        requirements: ['participantId' => '\d+']
    )]
    public function enregistrer(
        string $jeton,
        int $participantId,
        Request $request,
        PartieRepository $partieRepository,
        ParticipantRepository $participantRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Rechercher la partie grâce à son jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        if (!$partie) {
            throw $this->createNotFoundException(
                'Cette partie n’existe pas.'
            );
        }

        // Vérifier que la partie est toujours en cours
        if ($partie->getStatu() !== 'en_cours') {
            throw $this->createAccessDeniedException(
                'La saisie des scores n’est pas disponible.'
            );
        }

        // Vérifier que le participant appartient à cette partie
        // et qu'il est toujours actif
        $participant = $participantRepository->findOneBy([
            'id' => $participantId,
            'partie' => $partie,
            'statu' => 'actif',
        ]);

        if (!$participant) {
            throw $this->createNotFoundException(
                'Ce participant n’existe pas ou a été retiré de la partie.'
            );
        }

        // Récupérer les informations envoyées par le formulaire
        $cibleId = $request->request->getInt('cible_id');
        $numeroFleche = $request->request->getInt('numero_fleche');
        $valeurId = $request->request->getInt('valeur_id');

        // Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid(
            'saisie_score_' . $participantId . '_' . $cibleId . '_' . $numeroFleche,
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton de sécurité invalide.'
            );
        }

        // Vérifier le numéro de la flèche
        if (
            $numeroFleche < 1 ||
            $numeroFleche > $partie->getFlechesParCible()
        ) {
            throw $this->createNotFoundException(
                'Numéro de flèche invalide.'
            );
        }

        // Récupérer la cible actuellement en cours
        $ciblesDansOrdre = $this->getCiblesDansOrdre(
            $partie,
            $participant
        );

        $nombreCiblesValidees = $participant->getNombreCiblesValidees();

        // Vérifier que le participant n'a pas terminé toutes ses cibles
        if ($nombreCiblesValidees >= count($ciblesDansOrdre)) {
            throw $this->createAccessDeniedException(
                'Toutes les cibles ont déjà été validées.'
            );
        }

        // Identifier la cible actuelle
        $cibleActuelle = $ciblesDansOrdre[$nombreCiblesValidees];

        // Empêcher la modification d'une autre cible depuis cette page
        if ($cibleId !== $cibleActuelle->getId()) {
            throw $this->createAccessDeniedException(
                'Cette cible n’est pas la cible actuellement en cours.'
            );
        }

        // Rechercher la cible dans cette partie
        $cible = $entityManager->getRepository(Cible::class)->findOneBy([
            'id' => $cibleId,
            'partie' => $partie,
        ]);

        if (!$cible || !$cible->getGrilleDeNotation()) {
            throw $this->createNotFoundException(
                'Cette cible est introuvable ou ne possède pas de grille.'
            );
        }

        // Rechercher la valeur de notation
        $valeur = $entityManager
            ->getRepository(ValeurDeNotation::class)
            ->findOneBy([
                'id' => $valeurId,
                'grilleDeNotation' => $cible->getGrilleDeNotation(),
            ]);

        if (!$valeur) {
            throw $this->createNotFoundException(
                'Cette valeur de notation ne correspond pas à la grille de la cible.'
            );
        }

        // Rechercher si un score existe déjà pour cette flèche
        $score = $entityManager->getRepository(Score::class)->findOneBy([
            'participant' => $participant,
            'cible' => $cible,
            'numeroFleche' => $numeroFleche,
        ]);

        // Créer un score si aucun score n'existe
        if (!$score) {
            $score = new Score();

            $score->setParticipant($participant);
            $score->setCible($cible);
            $score->setNumeroFleche($numeroFleche);
            $score->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($score);
        } else {
            // Mettre à jour la date de modification
            $score->setUpdatedAt(new \DateTimeImmutable());
        }

        // Enregistrer la valeur choisie et les points
        $score->setValeurDeNotation($valeur);
        $score->setPoint($valeur->getPoints());

        $entityManager->flush();

        // Confirmer l'enregistrement
        $this->addFlash('success', 'Le score de la flèche a été enregistré.');

        // Revenir sur la feuille de scores
        return $this->redirectToRoute('app_saisie_score_participant', [
            'jeton' => $jeton,
            'participantId' => $participantId,
        ]);
    }


    // Valider la cible actuelle du participant
    #[Route(
        '/partie/{jeton}/participant/{participantId}/cible/valider',
        name: 'app_saisie_score_valider_cible',
        methods: ['POST'],
        requirements: ['participantId' => '\d+']
    )]
    public function validerCible(
        string $jeton,
        int $participantId,
        Request $request,
        PartieRepository $partieRepository,
        ParticipantRepository $participantRepository,
        ScoreRepository $scoreRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Rechercher la partie grâce à son jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        if (!$partie) {
            throw $this->createNotFoundException(
                'Cette partie n’existe pas.'
            );
        }

        // Vérifier que la partie est en cours
        if ($partie->getStatu() !== 'en_cours') {
            throw $this->createAccessDeniedException(
                'La validation des cibles n’est pas disponible.'
            );
        }

        // Vérifier que le participant appartient à cette partie
        // et qu'il est toujours actif
        $participant = $participantRepository->findOneBy([
            'id' => $participantId,
            'partie' => $partie,
            'statu' => 'actif',
        ]);

        if (!$participant) {
            throw $this->createNotFoundException(
                'Ce participant n’existe pas ou a été retiré de la partie.'
            );
        }

        // Récupérer l'identifiant de la cible envoyée
        $cibleId = $request->request->getInt('cible_id');

        // Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid(
            'valider_cible_' . $participantId . '_' . $cibleId,
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton de sécurité invalide.'
            );
        }

        // Récupérer les cibles dans l'ordre de passage du participant
        $ciblesDansOrdre = $this->getCiblesDansOrdre(
            $partie,
            $participant
        );

        // Récupérer le nombre de cibles déjà validées
        $nombreCiblesValidees = $participant->getNombreCiblesValidees();

        // Vérifier que toutes les cibles ne sont pas déjà validées
        if ($nombreCiblesValidees >= count($ciblesDansOrdre)) {
            throw $this->createAccessDeniedException(
                'Toutes les cibles ont déjà été validées.'
            );
        }

        // Identifier la cible actuelle
        $cibleActuelle = $ciblesDansOrdre[$nombreCiblesValidees];

        // Vérifier que la cible envoyée est bien la cible actuelle
        if ($cibleId !== $cibleActuelle->getId()) {
            throw $this->createAccessDeniedException(
                'Cette cible ne peut pas être validée.'
            );
        }

        // Récupérer les scores enregistrés pour cette cible
        $scores = $scoreRepository->findBy([
            'participant' => $participant,
            'cible' => $cibleActuelle,
        ]);

        // Organiser les scores par numéro de flèche
        $scoresParFleche = [];

        foreach ($scores as $score) {
            $scoresParFleche[$score->getNumeroFleche()] = $score;
        }

        // Vérifier que toutes les flèches possèdent un score
        for (
            $numeroFleche = 1;
            $numeroFleche <= $partie->getFlechesParCible();
            $numeroFleche++
        ) {
            if (!isset($scoresParFleche[$numeroFleche])) {
                $this->addFlash(
                    'error',
                    'Vous devez enregistrer toutes les flèches avant de valider cette cible.'
                );

                return $this->redirectToRoute('app_saisie_score_participant', [
                    'jeton' => $jeton,
                    'participantId' => $participantId,
                ]);
            }
        }

        // Augmenter le nombre de cibles validées
        $participant->setNombreCiblesValidees(
            $nombreCiblesValidees + 1
        );

        // Enregistrer la progression du participant
        $participant->setUpdatedAt(new \DateTimeImmutable());

        $entityManager->flush();

        // Confirmer la validation
        $this->addFlash('success', 'La cible a bien été validée.');

        // Revenir sur la feuille de scores
        return $this->redirectToRoute('app_saisie_score_participant', [
            'jeton' => $jeton,
            'participantId' => $participantId,
        ]);
    }


    // Afficher les cibles déjà validées par le participant
    #[Route(
        '/partie/{jeton}/participant/{participantId}/cibles-validees',
        name: 'app_saisie_score_cibles_validees',
        requirements: ['participantId' => '\d+']
    )]
    public function ciblesValidees(
        string $jeton,
        int $participantId,
        PartieRepository $partieRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Récupérer la partie grâce au jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        if (!$partie || $partie->getStatu() !== 'en_cours') {
            throw $this->createNotFoundException(
                'Cette partie est introuvable ou terminée.'
            );
        }

        // Récupérer le participant
        $participant = $entityManager
            ->getRepository(Participant::class)
            ->find($participantId);

        if (
            !$participant ||
            $participant->getPartie()->getId() !== $partie->getId() ||
            $participant->getStatu() !== 'actif'
        ) {
            throw $this->createNotFoundException(
                'Participant introuvable.'
            );
        }

        // Récupérer les cibles dans l'ordre de passage du participant
        $ciblesDansOrdre = $this->getCiblesDansOrdre(
            $partie,
            $participant
        );

        // Garder uniquement les cibles déjà validées
        $ciblesValidees = array_slice(
            $ciblesDansOrdre,
            0,
            $participant->getNombreCiblesValidees()
        );

        return $this->render('saisie_score/cibles_validees.html.twig', [
            'partie' => $partie,
            'participant' => $participant,
            'ciblesValidees' => $ciblesValidees,
        ]);
    }


    // Afficher une cible déjà validée pour corriger ses scores
    #[Route(
        '/partie/{jeton}/participant/{participantId}/cible/{cibleId}/correction',
        name: 'app_saisie_score_correction',
        requirements: [
            'participantId' => '\d+',
            'cibleId' => '\d+'
        ]
    )]
    public function correction(
        string $jeton,
        int $participantId,
        int $cibleId,
        PartieRepository $partieRepository,
        ParticipantRepository $participantRepository,
        ScoreRepository $scoreRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Rechercher la partie grâce au jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        if (!$partie || $partie->getStatu() !== 'en_cours') {
            throw $this->createNotFoundException(
                'Cette partie est introuvable ou terminée.'
            );
        }

        // Vérifier que le participant appartient à cette partie
        $participant = $participantRepository->findOneBy([
            'id' => $participantId,
            'partie' => $partie,
            'statu' => 'actif',
        ]);

        if (!$participant) {
            throw $this->createNotFoundException(
                'Participant introuvable.'
            );
        }

        // Récupérer les cibles dans l'ordre de passage du participant
        $ciblesDansOrdre = $this->getCiblesDansOrdre(
            $partie,
            $participant
        );

        // Récupérer uniquement les cibles déjà validées
        $ciblesValidees = array_slice(
            $ciblesDansOrdre,
            0,
            $participant->getNombreCiblesValidees()
        );

        // Rechercher la cible demandée dans cette partie
        $cible = $entityManager->getRepository(Cible::class)->findOneBy([
            'id' => $cibleId,
            'partie' => $partie,
        ]);

        // Vérifier que la cible existe et a bien été validée
        if (!$cible || !in_array($cible, $ciblesValidees, true)) {
            throw $this->createAccessDeniedException(
                'Cette cible n’a pas encore été validée.'
            );
        }

        // Vérifier que la cible possède une grille de notation
        if (!$cible->getGrilleDeNotation()) {
            throw $this->createNotFoundException(
                'Cette cible ne possède pas de grille de notation.'
            );
        }

        // Récupérer les scores déjà enregistrés pour cette cible
        $scores = $scoreRepository->findBy([
            'participant' => $participant,
            'cible' => $cible,
        ]);

        // Organiser les scores par numéro de flèche
        $scoresParFleche = [];

        foreach ($scores as $score) {
            $scoresParFleche[$score->getNumeroFleche()] = $score;
        }

        // Récupérer les valeurs de notation de la grille
        $valeursNotation = $cible
            ->getGrilleDeNotation()
            ->getValeurDeNotations()
            ->toArray();

        // Classer les valeurs selon leur ordre d'affichage
        usort($valeursNotation, function ($a, $b) {
            return $a->getOrdreAffichage() <=> $b->getOrdreAffichage();
        });

        // Afficher la page de correction
        return $this->render('saisie_score/correction.html.twig', [
            'partie' => $partie,
            'participant' => $participant,
            'cibleActuelle' => $cible,
            'valeursNotation' => $valeursNotation,
            'scoresParFleche' => $scoresParFleche,
        ]);
    }


    // Enregistrer la correction d'un score déjà validé
    #[Route(
        '/partie/{jeton}/participant/{participantId}/cible/{cibleId}/correction/enregistrer',
        name: 'app_saisie_score_correction_enregistrer',
        methods: ['POST'],
        requirements: [
            'participantId' => '\d+',
            'cibleId' => '\d+'
        ]
    )]
    public function correctionEnregistrer(
        string $jeton,
        int $participantId,
        int $cibleId,
        Request $request,
        PartieRepository $partieRepository,
        ParticipantRepository $participantRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Rechercher la partie grâce au jeton de partage
        $partie = $partieRepository->findOneBy([
            'jetonDePartage' => $jeton,
        ]);

        if (!$partie || $partie->getStatu() !== 'en_cours') {
            throw $this->createNotFoundException(
                'Cette partie est introuvable ou terminée.'
            );
        }

        // Vérifier que le participant appartient à cette partie
        // et qu'il est toujours actif
        $participant = $participantRepository->findOneBy([
            'id' => $participantId,
            'partie' => $partie,
            'statu' => 'actif',
        ]);

        if (!$participant) {
            throw $this->createNotFoundException(
                'Participant introuvable.'
            );
        }

        // Récupérer les informations envoyées par le formulaire
        $numeroFleche = $request->request->getInt('numero_fleche');
        $valeurId = $request->request->getInt('valeur_id');

        // Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid(
            'correction_score_' . $participantId . '_' . $cibleId . '_' . $numeroFleche,
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton de sécurité invalide.'
            );
        }

        // Vérifier le numéro de la flèche
        if (
            $numeroFleche < 1 ||
            $numeroFleche > $partie->getFlechesParCible()
        ) {
            throw $this->createNotFoundException(
                'Numéro de flèche invalide.'
            );
        }

        // Récupérer les cibles dans l'ordre de passage du participant
        $ciblesDansOrdre = $this->getCiblesDansOrdre(
            $partie,
            $participant
        );

        // Récupérer uniquement les cibles déjà validées
        $ciblesValidees = array_slice(
            $ciblesDansOrdre,
            0,
            $participant->getNombreCiblesValidees()
        );

        // Rechercher la cible demandée dans cette partie
        $cible = $entityManager->getRepository(Cible::class)->findOneBy([
            'id' => $cibleId,
            'partie' => $partie,
        ]);

        // Vérifier que la cible a déjà été validée
        if (!$cible || !in_array($cible, $ciblesValidees, true)) {
            throw $this->createAccessDeniedException(
                'Cette cible n’a pas encore été validée.'
            );
        }

        // Vérifier que la cible possède une grille de notation
        if (!$cible->getGrilleDeNotation()) {
            throw $this->createNotFoundException(
                'Cette cible ne possède pas de grille de notation.'
            );
        }

        // Rechercher la valeur de notation dans la grille de la cible
        $valeur = $entityManager
            ->getRepository(ValeurDeNotation::class)
            ->findOneBy([
                'id' => $valeurId,
                'grilleDeNotation' => $cible->getGrilleDeNotation(),
            ]);

        if (!$valeur) {
            throw $this->createNotFoundException(
                'Cette valeur ne correspond pas à la grille de la cible.'
            );
        }

        // Rechercher le score déjà enregistré pour cette flèche
        $score = $entityManager->getRepository(Score::class)->findOneBy([
            'participant' => $participant,
            'cible' => $cible,
            'numeroFleche' => $numeroFleche,
        ]);

        // Empêcher la création d'un nouveau score depuis la correction
        if (!$score) {
            throw $this->createNotFoundException(
                'Aucun score existant à corriger pour cette flèche.'
            );
        }

        // Modifier la valeur et les points du score existant
        $score->setValeurDeNotation($valeur);
        $score->setPoint($valeur->getPoints());
        $score->setUpdatedAt(new \DateTimeImmutable());

        // Enregistrer la correction
        $entityManager->flush();

        // Confirmer la correction
        $this->addFlash(
            'success',
            'Le score de la flèche a bien été corrigé.'
        );

        // Revenir sur la page de correction de la cible
        return $this->redirectToRoute('app_saisie_score_correction', [
            'jeton' => $jeton,
            'participantId' => $participantId,
            'cibleId' => $cibleId,
        ]);
    }


    /**
     * Récupérer les cibles dans l'ordre de passage du participant
     */
    private function getCiblesDansOrdre(
        Partie $partie,
        Participant $participant
    ): array {

        // Récupérer toutes les cibles de la partie
        $cibles = $partie->getCibles()->toArray();

        // Classer les cibles par numéro croissant
        usort($cibles, function ($a, $b) {
            return $a->getNumero() <=> $b->getNumero();
        });

        // Récupérer les numéros des cibles
        $numerosCibles = array_map(function ($cible) {
            return $cible->getNumero();
        }, $cibles);

        // Rechercher la position de la cible de départ
        $indexDepart = array_search(
            $participant->getCibleDepart(),
            $numerosCibles,
            true
        );

        // Vérifier que la cible de départ existe
        if ($indexDepart === false) {
            throw $this->createNotFoundException(
                'La cible de départ du participant est introuvable.'
            );
        }

        // Réorganiser les cibles en commençant par la cible de départ
        return array_merge(
            array_slice($cibles, $indexDepart),
            array_slice($cibles, 0, $indexDepart)
        );
    }
}