<?php

namespace App\Controller\Admin;

use App\Repository\PartieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(PartieRepository $partieRepository): Response
    {
        // Récupérer les statistiques des parties
        $totalParties = $partieRepository->countParties();
        $partiesBrouillon = $partieRepository->countByStatu('brouillon');
        $partiesEnCours = $partieRepository->countByStatu('en_cours');
        $partiesTerminees = $partieRepository->countByStatu('terminee');

        // Envoyer les statistiques au template Twig
        return $this->render('admin/dashboard.html.twig', [
            'totalParties' => $totalParties,
            'partiesBrouillon' => $partiesBrouillon,
            'partiesEnCours' => $partiesEnCours,
            'partiesTerminees' => $partiesTerminees,
        ]);
    }
}
