<?php

namespace App\Controller;

use App\Entity\Paiement;
use App\Repository\PaiementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PaiementController extends AbstractController
{
    #[Route('/payment/full', name: 'app_fullPaiement')]
    public function showFullPaiement(PaiementRepository $paiementRepository): Response
    {
        // Get the currently logged-in user
        $user = $this->getUser();

        if (!$user) {
            // Redirect to login if no user is logged in
            $this->addFlash('error', 'Vous devez être connecté pour voir votre historique de paiements.');
            return $this->redirectToRoute('app_login');
        }

        // Get payments for the current user, ordered by creation date
        $paiements = $paiementRepository->findBy(
            ['user' => $user], 
            ['createdAt' => 'DESC']
        );

        return $this->render('paiement/showpaiement.html.twig', [
            'paiements' => $paiements,
        ]);
    }

    #[Route('/paiement/history', name: 'app_paiement_history')]
    public function showPaiement(PaiementRepository $paiementRepository): Response
    {
        return $this->redirectToRoute('app_fullPaiement');
    }
} 