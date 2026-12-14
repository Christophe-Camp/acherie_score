<?php

namespace App\Controller\Admin;

use App\Entity\Partie;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/admin')]
class QrCodeController extends AbstractController
{
    // Générer le QR code d'une partie
    #[Route(
        '/partie/{id}/qr-code',
        name: 'admin_partie_qr_code',
        methods: ['GET']
    )]
    public function generer(Partie $partie): Response
    {
        // Construire le lien public de la partie
        $lienPartage = $this->generateUrl(
            'app_participant_partie',
            [
                'jeton' => $partie->getJetonDePartage()
            ],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Créer le QR code avec le lien de partage
        $qrCode = new QrCode(
            data: $lienPartage,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        // Générer l'image au format SVG
        $writer = new SvgWriter();

        $resultat = $writer->write($qrCode);

        // Retourner l'image au navigateur
        return new Response(
            $resultat->getString(),
            Response::HTTP_OK,
            [
                'Content-Type' => $resultat->getMimeType()
            ]
        );
    }
}
