<?php

namespace App\Controller;

use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;  // Import missing EntityManagerInterface
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class CategorieController extends AbstractController
{
    #[Route('/FormCategorie', name: 'app_Categorie')]
    public function Categorie(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Categorie
        $Categorie = new Categorie();

        // Traiter la soumission du formulaire
        if ($request->isMethod('POST')) {
            $nom = $request->request->get('nom');
            $description = $request->request->get('description');
            $statut = $request->request->get('statut');

            // Vérifier que tous les champs requis sont remplis
            if (empty($nom) || empty($description) || empty($statut)) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Categorie');
            }

            // Setting the data into the Categorie object
            $Categorie->setNom($nom);
            $Categorie->setDescription($description);
            $Categorie->setStatut($statut);

            // Persist and flush to the database
            $entityManager->persist($Categorie);
            $entityManager->flush();

            $this->addFlash('success', 'Categorie soumis avec succès.');
            return $this->redirectToRoute('app_Categorie');
        }

        return $this->render('categorie/index.html.twig');
    }

    #[Route('/fullCategories', name: 'app_fullCategories')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all categories from the database
        $Categories = $entityManager->getRepository(Categorie::class)->findAll();

        // Render the show template with the categories
        return $this->render('Categorie/show.html.twig', [
            'Categories' => $Categories,
        ]);
    }

    #[Route('/Categorie/edit/{id}', name: 'app_Categorie_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Find the category by ID
        $Categorie = $entityManager->getRepository(Categorie::class)->find($id);

        // Check if the category exists
        if (!$Categorie) {
            $this->addFlash('error', 'Categorie non trouvé.');
            return $this->redirectToRoute('app_fullCategories');
        }

        // Handle the form submission and update the category
        if ($request->isMethod('POST')) {
            $Categorie->setNom($request->request->get('nom'));
            $Categorie->setDescription($request->request->get('description'));
            $Categorie->setStatut($request->request->get('statut'));

            $entityManager->flush();
            $this->addFlash('success', 'Categorie modifié avec succès.');

            return $this->redirectToRoute('app_fullCategories');
        }

        return $this->render('Categorie/edit.html.twig', [
            'Categorie' => $Categorie,
        ]);
    }

    // Delete Route
    #[Route('/Categorie/delete/{id}', name: 'app_Categorie_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Find the category by ID
        $Categorie = $entityManager->getRepository(Categorie::class)->find($id);

        // Check if the category exists
        if (!$Categorie) {
            $this->addFlash('error', 'Categorie non trouvé.');
            return new Response('Categorie non trouvé.', Response::HTTP_NOT_FOUND);
        }

        // Remove and flush the category from the database
        $entityManager->remove($Categorie);
        $entityManager->flush();

        $this->addFlash('success', 'Categorie supprimé avec succès.');
        return new Response('Categorie supprimé avec succès.', Response::HTTP_OK);
    }
}
