<?php

namespace App\Controller;

use App\Entity\Vehicule;
use Doctrine\ORM\EntityManagerInterface;  // Import missing EntityManagerInterface
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class VehiculeController extends AbstractController
{
    #[Route('/FormVehicule', name: 'app_Vehicule')]
    public function Vehicule(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Vehicule
        $vehicule = new Vehicule();

        // Traiter la soumission du formulaire
        if ($request->isMethod('POST')) {
            $modele = $request->request->get('modele');
            $immatriculation = $request->request->get('immatriculation');
            $statut = $request->request->get('statut');
            $kilometrage = $request->request->get('kilometrage');
            $carburant = $request->request->get('carburant');
            $pressionPneus = $request->request->get('pressionPneus');
            $temperateurMoteur = $request->request->get('temperateurMoteur');
            $loacalisation = $request->request->get('loacalisation');
            $batterie = $request->request->get('batterie');
            $connectiviteBlutooth = $request->request->get('connectiviteBlutooth');
            $connectiviteWifi = $request->request->get('connectiviteWifi');
            $moteurConnecte = $request->request->get('moteurConnecte');

            // Vérifier que tous les champs requis sont remplis
            if (empty($modele) || empty($immatriculation) || empty($statut)) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Vehicule');
            }

            // Setting the data into the Vehicule object
            $vehicule->setModele($modele);
            $vehicule->setImmatriculation($immatriculation);
            $vehicule->setStatut($statut);
            $vehicule->setKilometrage($kilometrage);
            $vehicule->setCarburant($carburant);
            $vehicule->setPressionPneus($pressionPneus);
            $vehicule->setTemperateurMoteur($temperateurMoteur);
            $vehicule->setLoacalisation($loacalisation);
            $vehicule->setBatterie($batterie);
            $vehicule->setConnectiviteBlutooth($connectiviteBlutooth);
            $vehicule->setConnectiviteWifi($connectiviteWifi);
            $vehicule->setMoteurConnecte($moteurConnecte);

            // Persist and flush to the database
            $entityManager->persist($vehicule);
            $entityManager->flush();

            $this->addFlash('success', 'Vehicule soumis avec succès.');
            return $this->redirectToRoute('app_Vehicule');
        }

        return $this->render('vehicule/index.html.twig');
    }

    #[Route('/fullVehicules', name: 'app_fullVehicules')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all vehicles from the database
        $vehicules = $entityManager->getRepository(Vehicule::class)->findAll();

        // Render the show template with the vehicles
        return $this->render('Vehicule/show.html.twig', [
            'Vehicules' => $vehicules,
        ]);
    }

    #[Route('/Vehicule/edit/{id}', name: 'app_Vehicule_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Find the vehicle by ID
        $vehicule = $entityManager->getRepository(Vehicule::class)->find($id);

        // Check if the vehicle exists
        if (!$vehicule) {
            $this->addFlash('error', 'Vehicule non trouvé.');
            return $this->redirectToRoute('app_fullVehicules');
        }

        // Handle the form submission and update the vehicle
        if ($request->isMethod('POST')) {
            $vehicule->setModele($request->request->get('modele'));
            $vehicule->setImmatriculation($request->request->get('immatriculation'));
            $vehicule->setStatut($request->request->get('statut'));
            $vehicule->setKilometrage($request->request->get('kilometrage'));
            $vehicule->setCarburant($request->request->get('carburant'));
            $vehicule->setPressionPneus($request->request->get('pressionPneus'));
            $vehicule->setTemperateurMoteur($request->request->get('temperateurMoteur'));
            $vehicule->setLoacalisation($request->request->get('loacalisation'));
            $vehicule->setBatterie($request->request->get('batterie'));
            $vehicule->setConnectiviteBlutooth($request->request->get('connectiviteBlutooth'));
            $vehicule->setConnectiviteWifi($request->request->get('connectiviteWifi'));
            $vehicule->setMoteurConnecte($request->request->get('moteurConnecte'));

            $entityManager->flush();
            $this->addFlash('success', 'Vehicule modifié avec succès.');

            return $this->redirectToRoute('app_fullVehicules');
        }

        return $this->render('Vehicule/edit.html.twig', [
            'vehicule' => $vehicule,
        ]);
    }

    // Delete Route
    #[Route('/Vehicule/delete/{id}', name: 'app_Vehicule_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Find the vehicle by ID
        $vehicule = $entityManager->getRepository(Vehicule::class)->find($id);

        // Check if the vehicle exists
        if (!$vehicule) {
            $this->addFlash('error', 'Vehicule non trouvé.');
            return new Response('Vehicule non trouvé.', Response::HTTP_NOT_FOUND);
        }

        // Remove and flush the vehicle from the database
        $entityManager->remove($vehicule);
        $entityManager->flush();

        $this->addFlash('success', 'Vehicule supprimé avec succès.');
        return new Response('Vehicule supprimé avec succès.', Response::HTTP_OK);
    }
}
