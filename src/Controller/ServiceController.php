<?php

namespace App\Controller;

use App\Entity\Service; // Importer l'entité Service
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class ServiceController extends AbstractController
{
    // Route pour afficher le formulaire de création du service
    #[Route('/FormService', name: 'app_Service')]
    public function service(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Service
        $service = new Service();

        // Traitement de la soumission du formulaire
        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');

            // Récupérer le fichier d'image téléchargé
            $imageFile = $request->files->get('image');

            // Vérifier que les champs requis sont remplis
            if (empty($title) || empty($description) || !$imageFile) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Service');
            }

            // Générer un nom de fichier unique pour l'image téléchargée
            $newFilename = uniqid() . '.' . $imageFile->guessExtension();

            // Définir le répertoire d'upload
            $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

            try {
                // Déplacer le fichier dans le répertoire d'upload
                $imageFile->move($uploadDirectory, $newFilename);
            } catch (FileException $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de l\'upload de l\'image.');
                return $this->redirectToRoute('app_Service');
            }

            // Affecter les données dans l'objet Service
            $service->setTitle($title);
            $service->setDescription($description);
            $service->setImagePath('uploads/' . $newFilename); // Stocker le chemin de l'image

            // Persister et enregistrer dans la base de données
            $entityManager->persist($service);
            $entityManager->flush();

            $this->addFlash('success', 'Service soumis avec succès.');
            return $this->redirectToRoute('app_Service');
        }

        return $this->render('service/index.html.twig');
    }

    // Route pour afficher tous les services
    #[Route('/fullServices', name: 'app_fullServices')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Récupérer tous les services de la base de données
        $services = $entityManager->getRepository(Service::class)->findAll();

        // Rendre le template de show avec les services
        return $this->render('service/show.html.twig', [
            'services' => $services, // Assurez-vous que cette ligne est présente
        ]);
    }

    // Route pour modifier un service existant
    #[Route('/Service/edit/{id}', name: 'app_Service_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Trouver le service par ID
        $service = $entityManager->getRepository(Service::class)->find($id);

        // Vérifier si le service existe
        if (!$service) {
            $this->addFlash('error', 'Service non trouvé.');
            return $this->redirectToRoute('app_fullServices');
        }

        // Traitement de la soumission du formulaire et mise à jour du service
        if ($request->isMethod('POST')) {
            $service->setTitle($request->request->get('title'));
            $service->setDescription($request->request->get('description'));
            $service->setImagePath($request->request->get('imagePath'));

            $entityManager->flush();
            $this->addFlash('success', 'Service modifié avec succès.');

            return $this->redirectToRoute('app_fullServices');
        }

        return $this->render('service/edit.html.twig', [
            'service' => $service,
        ]);
    }

    // Route pour supprimer un service
    #[Route('/Service/delete/{id}', name: 'app_Service_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Trouver le service par ID
        $service = $entityManager->getRepository(Service::class)->find($id);

        // Vérifier si le service existe
        if (!$service) {
            $this->addFlash('error', 'Service non trouvé.');
            return $this->redirectToRoute('app_fullServices');
        }

        // Supprimer et enregistrer le service de la base de données
        $entityManager->remove($service);
        $entityManager->flush();

        // Afficher un message de succès
        $this->addFlash('success', 'Service supprimé avec succès.');

        // Rediriger vers la liste des services
        return $this->redirectToRoute('app_fullServices');
    }
}
