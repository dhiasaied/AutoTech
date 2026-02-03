<?php

namespace App\Controller;

use App\Entity\Stock;
use Doctrine\ORM\EntityManagerInterface;  // Import missing EntityManagerInterface
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class StockController extends AbstractController
{
    #[Route('/FormStock', name: 'app_Stock')]
    public function stock(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Stock
        $stock = new Stock();

        // Traiter la soumission du formulaire
        if ($request->isMethod('POST')) {
            $pieceNom = $request->request->get('pieceNom');
            $quantite = $request->request->get('quantite');
            $prixUnitaire = $request->request->get('prixUnitaire');
            $fournisseur = $request->request->get('fournisseur');

            // Vérifier que tous les champs requis sont remplis
            if (empty($pieceNom) || empty($quantite) || empty($prixUnitaire) || empty($fournisseur)) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_Stock');
            }

            // Setting the data into the Stock object
            $stock->setPieceNom($pieceNom);
            $stock->setQuantite((int) $quantite); // Ensure quantity is cast to integer
            $stock->setPrixUnitaire((float) $prixUnitaire); // Ensure price is cast to float
            $stock->setFournisseur($fournisseur);

            // Persist and flush to the database
            $entityManager->persist($stock);
            $entityManager->flush();

            $this->addFlash('success', 'Stock soumis avec succès.');
            return $this->redirectToRoute('app_Stock');
        }

        return $this->render('stock/index.html.twig');
    }

    #[Route('/fullStock', name: 'app_fullStock')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all stocks from the database
        $stocks = $entityManager->getRepository(Stock::class)->findAll();

        // Render the show template with the stocks
        return $this->render('Stock/show.html.twig', [
            'stocks' => $stocks,
        ]);
    }

    #[Route('/Stock/edit/{id}', name: 'app_Stock_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Find the stock by ID
        $stock = $entityManager->getRepository(Stock::class)->find($id);

        // Check if the stock exists
        if (!$stock) {
            $this->addFlash('error', 'Stock non trouvé.');
            return $this->redirectToRoute('app_fullStock');
        }

        // Handle the form submission and update the stock
        if ($request->isMethod('POST')) {
            $stock->setPieceNom($request->request->get('pieceNom'));
            $stock->setQuantite((int) $request->request->get('quantite'));
            $stock->setPrixUnitaire((float) $request->request->get('prixUnitaire'));
            $stock->setFournisseur($request->request->get('fournisseur'));

            $entityManager->flush();
            $this->addFlash('success', 'Stock modifié avec succès.');

            return $this->redirectToRoute('app_fullStock');
        }

        return $this->render('Stock/edit.html.twig', [
            'stock' => $stock,
        ]);
    }

    // Delete Route
    #[Route('/Stock/delete/{id}', name: 'app_Stock_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Find the stock by ID
        $stock = $entityManager->getRepository(Stock::class)->find($id);

        // Check if the stock exists
        if (!$stock) {
            $this->addFlash('error', 'Stock non trouvé.');
            return new Response('Stock non trouvé.', Response::HTTP_NOT_FOUND);
        }

        // Remove and flush the stock from the database
        $entityManager->remove($stock);
        $entityManager->flush();

        $this->addFlash('success', 'Stock supprimé avec succès.');
        return new Response('Stock supprimé avec succès.', Response::HTTP_OK);
    }
}
