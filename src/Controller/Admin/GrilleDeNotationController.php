
<?php

namespace App\Controller\Admin;

use App\Entity\Partie;
use App\Entity\GrilleDeNotation;
use App\Form\GrilleDeNotationType;
use App\Repository\GrilleDeNotationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GrilleDeNotationController extends AbstractController
{
    // Afficher les grilles de notation d'une partie
    #[Route('/admin/partie/{id}/grilles', name: 'admin_grille_index', requirements: ['id' => '\d+'])]
    public function index(
        Partie $partie,
        GrilleDeNotationRepository $grilleDeNotationRepository
    ): Response {

        // Récupérer les grilles associées à cette partie
        $grilles = $grilleDeNotationRepository->findByPartie($partie->getId());

        // Envoyer les grilles et la partie au template Twig
        return $this->render('admin/grille_de_notation/index.html.twig', [
            'partie' => $partie,
            'grilles' => $grilles,
        ]);
    }

    // Créer une grille de notation pour une partie
    #[Route('/admin/partie/{id}/grilles/nouvelle', name: 'admin_grille_new', requirements: ['id' => '\d+'])]
    public function new(
        Partie $partie,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        // Création d'une nouvelle grille
        $grille = new GrilleDeNotation();

        // Création du formulaire
        $form = $this->createForm(GrilleDeNotationType::class, $grille);

        // Récupération et traitement des données
        $form->handleRequest($request);

        // Vérification de l'envoi et de la validité du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Associer la grille à la partie
            $grille->setPartie($partie);

            // Enregistrer la date de création
            $grille->setCreatedAt(new \DateTimeImmutable());

            // Préparer l'enregistrement
            $entityManager->persist($grille);

            // Exécuter l'enregistrement
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La grille de notation a bien été créée.');

            // Retourner à la liste des grilles
            return $this->redirectToRoute('admin_grille_index', [
                'id' => $partie->getId(),
            ]);
        }

        // Afficher le formulaire
        return $this->render('admin/grille_de_notation/new.html.twig', [
            'form' => $form,
            'partie' => $partie,
        ]);
    }
}
