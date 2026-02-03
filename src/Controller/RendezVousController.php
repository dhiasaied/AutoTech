<?php

namespace App\Controller;

use App\Repository\RendezVousRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/back')]
class RendezVousController extends AbstractController
{
    #[Route('/rendez-vous', name: 'app_rendez_vous')]
    public function index(RendezVousRepository $rendezVousRepository): Response
    {
        $rendezVous = $rendezVousRepository->findAll();
        
        return $this->render('admin/rendez_vous/index.html.twig', [
            'rendezVous' => $rendezVous
        ]);
    }
}
