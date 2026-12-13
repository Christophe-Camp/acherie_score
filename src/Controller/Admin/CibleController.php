<?php

namespace App\Controller\Admin;

use App\Entity\Partie;
use App\Entity\Cible;
use App\Entity\GrilleDeNotation;
use App\Repository\CibleRepository;
use App\Repository\GrilleDeNotationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CibleController extends AbstractController
{
    // Afficher les cibles d'une partie
    #[Route('/admin/partie/{id}/cibles', name: 'admin_cible_index', requirements: ['id' => '\d+'])]
    public function index(
        Partie $partie,
        CibleRepository $cibleRepository,
        GrilleDeNotationRepository $grilleDeNotationRepository
    ): Response {

        // Récupérer les cibles de la partie
        $cibles = $cibleRepository->findBy(
            ['partie' => $partie],
            ['numero' => 'ASC']
        );

        // Récupérer les grilles de notation de la partie
        $grilles = $grilleDeNotationRepository->findByPartie($partie->getId());

        return $this->render('admin/cible/index.html.twig', [
            'partie' => $partie,
            'cibles' => $cibles,
            'grilles' => $grilles,
        ]);
    }

    // Attribuer une grille de notation à plusieurs cibles
    #[Route('/admin/partie/{id}/cibles/attribuer-grille', name: 'admin_cible_attribuer_grille', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function attribuerGrille(
        Partie $partie,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        // Vérifier le jeton de sécurité du formulaire
        if (!$this->isCsrfTokenValid(
            'attribuer_grille' . $partie->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        // Récupérer l'identifiant de la grille sélectionnée
        $grilleId = $request->request->get('grille_id');

        // Récupérer les identifiants des cibles cochées
        $cibleIds = $request->request->all('cible_ids');

        // Vérifier qu'une grille et des cibles ont été sélectionnées
        if (empty($grilleId) || empty($cibleIds)) {
            $this->addFlash('error', 'Veuillez sélectionner une grille et au moins une cible.');

            return $this->redirectToRoute('admin_cible_index', [
                'id' => $partie->getId(),
            ]);
        }

        // Récupérer la grille sélectionnée
        $grille = $entityManager->getRepository(GrilleDeNotation::class)
            ->find((int) $grilleId);

        // Vérifier que la grille appartient bien à cette partie
        if (!$grille || $grille->getPartie()->getId() !== $partie->getId()) {
            $this->addFlash('error', 'La grille sélectionnée est invalide.');

            return $this->redirectToRoute('admin_cible_index', [
                'id' => $partie->getId(),
            ]);
        }

        // Éviter les identifiants en double
        $cibleIds = array_unique(array_map('intval', $cibleIds));

        // Récupérer uniquement les cibles appartenant à cette partie
        $cibles = $entityManager->getRepository(Cible::class)->findBy([
            'id' => $cibleIds,
            'partie' => $partie,
        ]);

        // Vérifier que toutes les cibles sélectionnées appartiennent à cette partie
        if (count($cibles) !== count($cibleIds)) {
            $this->addFlash('error', 'Une ou plusieurs cibles sélectionnées sont invalides.');

            return $this->redirectToRoute('admin_cible_index', [
                'id' => $partie->getId(),
            ]);
        }

        // Attribuer la même grille à toutes les cibles sélectionnées
        foreach ($cibles as $cible) {
            $cible->setGrilleDeNotation($grille);
        }

        // Enregistrer les modifications
        $entityManager->flush();

        // Message de confirmation
        $this->addFlash('success', 'La grille a bien été attribuée aux cibles sélectionnées.');

        return $this->redirectToRoute('admin_cible_index', [
            'id' => $partie->getId(),
        ]);
    }
}
