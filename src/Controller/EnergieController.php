<?php

namespace App\Controller;

use App\Entity\Energie;
use Doctrine\ORM\EntityManagerInterface; // Import missing EntityManagerInterface
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class EnergieController extends AbstractController
{
    #[Route('/FormEnergie', name: 'app_Energie')]
    public function Energie(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Energie
        $Energie = new Energie();

        // Traiter la soumission du formulaire
        if ($request->isMethod('POST')) {
            $timestamp = $request->request->get('timestamp');
            $energyLevel = $request->request->get('energyLevel');
            $energyConsumed = $request->request->get('energyConsumed');
            $energyRegenerated = $request->request->get('energyRegenerated');
            $chargingStatus = $request->request->get('chargingStatus');
            $remainingRange = $request->request->get('remainingRange');

            // Vérifier que tous les champs requis sont remplis
            if (empty($energyLevel) || empty($energyConsumed) || empty($energyRegenerated) || empty($chargingStatus)) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Energie');
            }

            // Setting the data into the Energie object
            $Energie->setTimestamp(new \DateTime($timestamp));
            $Energie->setEnergyLevel((float)$energyLevel);
            $Energie->setEnergyConsumed((float)$energyConsumed);
            $Energie->setEnergyRegenerated((float)$energyRegenerated);
            $Energie->setChargingStatus($chargingStatus);
            $Energie->setRemainingRange((float)$remainingRange);

            // Persist and flush to the database
            $entityManager->persist($Energie);
            $entityManager->flush();

            $this->addFlash('success', 'Energie soumis avec succès.');
            return $this->redirectToRoute('app_Energie');
        }

        return $this->render('energie/index.html.twig');
    }

    #[Route('/fullEnergies', name: 'app_fullEnergies')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all energies from the database
        $Energies = $entityManager->getRepository(Energie::class)->findAll();

        // Render the show template with the energies
        return $this->render('Energie/show.html.twig', [
            'Energies' => $Energies,
        ]);
    }

    #[Route('/Energie/edit/{id}', name: 'app_Energie_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Find the energy by ID
        $Energie = $entityManager->getRepository(Energie::class)->find($id);

        // Check if the energy exists
        if (!$Energie) {
            $this->addFlash('error', 'Energie non trouvé.');
            return $this->redirectToRoute('app_fullEnergies');
        }

        // Handle the form submission and update the energy
        if ($request->isMethod('POST')) {
            $Energie->setTimestamp(new \DateTime($request->request->get('timestamp')));
            $Energie->setEnergyLevel((float)$request->request->get('energyLevel'));
            $Energie->setEnergyConsumed((float)$request->request->get('energyConsumed'));
            $Energie->setEnergyRegenerated((float)$request->request->get('energyRegenerated'));
            $Energie->setChargingStatus($request->request->get('chargingStatus'));
            $Energie->setRemainingRange((float)$request->request->get('remainingRange'));

            $entityManager->flush();
            $this->addFlash('success', 'Energie modifié avec succès.');

            return $this->redirectToRoute('app_fullEnergies');
        }

        return $this->render('Energie/edit.html.twig', [
            'Energie' => $Energie,
        ]);
    }

    // Delete Route
    #[Route('/Energie/delete/{id}', name: 'app_Energie_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Find the energy by ID
        $Energie = $entityManager->getRepository(Energie::class)->find($id);

        // Check if the energy exists
        if (!$Energie) {
            $this->addFlash('error', 'Energie non trouvé.');
            return new Response('Energie non trouvé.', Response::HTTP_NOT_FOUND);
        }

        // Remove and flush the energy from the database
        $entityManager->remove($Energie);
        $entityManager->flush();

        $this->addFlash('success', 'Energie supprimé avec succès.');
        return new Response('Energie supprimé avec succès.', Response::HTTP_OK);
    }
}
