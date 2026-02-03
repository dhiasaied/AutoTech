<?php

namespace App\Controller;

use App\Entity\Modeles; // Importer l'entité Modeles
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class ModelesController extends AbstractController
{
    // Route pour afficher le formulaire de création du modèle
    #[Route('/FormModeles', name: 'app_Modeles')]
    public function modeles(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Modeles
        $modeles = new Modeles();

        // Traitement de la soumission du formulaire
        if ($request->isMethod('POST')) {
            $nom = $request->request->get('nom');
            $description = $request->request->get('description');
            $prix = $request->request->get('prix');
            
            // Récupérer le fichier d'image téléchargé
            $imageFile = $request->files->get('image');  // Récupérer le fichier d'image

            // Vérifier que les champs requis sont remplis
            if (empty($nom) || empty($description) || empty($prix) || !$imageFile) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Modeles');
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
                return $this->redirectToRoute('app_Modeles');
            }

            // Affecter les données dans l'objet Modeles
            $modeles->setNom($nom);
            $modeles->setDescription($description);
            $modeles->setImagePath('uploads/' . $newFilename); // Stocker le chemin de l'image
            $modeles->setPrix($prix);

            // Persister et enregistrer dans la base de données
            $entityManager->persist($modeles);
            $entityManager->flush();

            $this->addFlash('success', 'Modèle soumis avec succès.');
            return $this->redirectToRoute('app_Modeles');
        }

        return $this->render('modeles/index.html.twig');
    }

    // Route pour afficher tous les modèles
    #[Route('/fullModeles', name: 'app_fullModeles')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Récupérer tous les modèles de la base de données
        $modeles = $entityManager->getRepository(Modeles::class)->findAll();

        // Rendre le template de show avec les modèles
        return $this->render('modeles/show.html.twig', [
            'modeles' => $modeles,
        ]);
    }

    // Route pour modifier un modèle existant
    #[Route('/Modeles/edit/{id}', name: 'app_Modeles_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Trouver le modèle par ID
        $modeles = $entityManager->getRepository(Modeles::class)->find($id);

        // Vérifier si le modèle existe
        if (!$modeles) {
            $this->addFlash('error', 'Modèle non trouvé.');
            return $this->redirectToRoute('app_fullModeles');
        }

        // Traitement de la soumission du formulaire et mise à jour du modèle
        if ($request->isMethod('POST')) {
            $modeles->setNom($request->request->get('nom'));
            $modeles->setDescription($request->request->get('description'));
            $modeles->setImagePath($request->request->get('imagePath'));
            $modeles->setPrix($request->request->get('prix'));

            $entityManager->flush();
            $this->addFlash('success', 'Modèle modifié avec succès.');

            return $this->redirectToRoute('app_fullModeles');
        }

        return $this->render('modeles/edit.html.twig', [
            'modeles' => $modeles,
        ]);
    }

    // Route pour supprimer un modèle
    #[Route('/Modeles/delete/{id}', name: 'app_Modeles_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Trouver le modèle par ID
        $modeles = $entityManager->getRepository(Modeles::class)->find($id);

        // Vérifier si le modèle existe
        if (!$modeles) {
            $this->addFlash('error', 'Modèle non trouvé.');
            return new Response('Modèle non trouvé.', Response::HTTP_NOT_FOUND);
        }

        // Supprimer et enregistrer le modèle de la base de données
        $entityManager->remove($modeles);
        $entityManager->flush();

        $this->addFlash('success', 'Modèle supprimé avec succès.');
        return $this->redirectToRoute('app_fullModeles');
    }
}
