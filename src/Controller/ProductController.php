<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Modeles;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class ProductController extends AbstractController
{
    // Route pour afficher le formulaire de création du produit
    #[Route('/FormProduct', name: 'app_Product')]
    public function product(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Product
        $product = new Product();

        // Traitement de la soumission du formulaire
        if ($request->isMethod('POST')) {
            // Récupérer les données du formulaire
            $name = $request->request->get('name');
            $description = $request->request->get('description');
            $category = $request->request->get('category');
            $price = $request->request->get('price');  // Récupérer le prix

            // Récupérer le fichier d'image téléchargé
            $imageFile = $request->files->get('image');

            // Vérifier que les champs requis sont remplis
            if (empty($name) || empty($description) || empty($category) || !$imageFile || empty($price)) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Product');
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
                return $this->redirectToRoute('app_Product');
            }

            // Affecter les données dans l'objet Product
            $product->setName($name);
            $product->setDescription($description);
            $product->setImagePath('uploads/' . $newFilename);  // Stocker le chemin de l'image
            $product->setCategory($category);
            $product->setPrice(floatval($price));  // Stocker le prix

            // Persister et enregistrer dans la base de données
            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'Produit soumis avec succès.');
            return $this->redirectToRoute('app_Product');
        }

        return $this->render('product/index.html.twig');
    }

    // Route pour afficher tous les produits
    #[Route('/fullProducts', name: 'app_fullProducts')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Récupérer tous les produits de la base de données
        $products = $entityManager->getRepository(Product::class)->findAll();

        // Rendre le template de show avec les produits
        return $this->render('product/show.html.twig', [
            'products' => $products,
        ]);
    }

    // Route pour modifier un produit existant
    #[Route('/Product/edit/{id}', name: 'app_Product_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Trouver le produit par ID
        $product = $entityManager->getRepository(Product::class)->find($id);

        // Vérifier si le produit existe
        if (!$product) {
            $this->addFlash('error', 'Produit non trouvé.');
            return $this->redirectToRoute('app_fullProducts');
        }

        // Traitement de la soumission du formulaire et mise à jour du produit
        if ($request->isMethod('POST')) {
            // Mettre à jour les informations du produit
            $product->setName($request->request->get('name'));
            $product->setDescription($request->request->get('description'));
            $product->setCategory($request->request->get('category'));
            $product->setPrice(floatval($request->request->get('price')));  // Mettre à jour le prix

            // Mettre à jour l'image si un fichier a été téléchargé
            $imageFile = $request->files->get('image');
            if ($imageFile) {
                $newFilename = uniqid() . '.' . $imageFile->guessExtension();
                $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';
                try {
                    $imageFile->move($uploadDirectory, $newFilename);
                    $product->setImagePath('uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Une erreur est survenue lors de l\'upload de l\'image.');
                    return $this->redirectToRoute('app_Product_edit', ['id' => $id]);
                }
            }

            // Enregistrer les modifications dans la base de données
            $entityManager->flush();
            $this->addFlash('success', 'Produit modifié avec succès.');

            return $this->redirectToRoute('app_fullProducts');
        }

        return $this->render('product/edit.html.twig', [
            'product' => $product,
        ]);
    }

    // Route pour supprimer un produit
    #[Route('/Product/delete/{id}', name: 'app_Product_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Trouver le produit par ID
        $product = $entityManager->getRepository(Product::class)->find($id);

        // Vérifier si le produit existe
        if (!$product) {
            $this->addFlash('error', 'Produit non trouvé.');
            return new Response('Produit non trouvé.', Response::HTTP_NOT_FOUND);
        }

        // Supprimer et enregistrer le produit de la base de données
        $entityManager->remove($product);
        $entityManager->flush();

        $this->addFlash('success', 'Produit supprimé avec succès.');
        return $this->redirectToRoute('app_fullProducts');
    }

    // Route pour afficher la liste des produits
    #[Route('/product/list', name: 'app_product_list')]
    public function list(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all products from the database
        $products = $entityManager->getRepository(Product::class)->findAll();
        
        // Retrieve all car models from the database
        $modeles = $entityManager->getRepository(Modeles::class)->findAll();

        // Render the list template with both products and models
        return $this->render('product/list.html.twig', [
            'products' => $products,
            'modeles' => $modeles
        ]);
    }
}
