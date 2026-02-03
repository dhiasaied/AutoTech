<?php

namespace App\Controller;

use App\Entity\Modeles;
use App\Repository\ModelesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class DevisController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/demande/{id}', name: 'app_demande')]
    public function demandeDevis(Modeles $modeles): Response
    {
        // Vérification de la connexion de l'utilisateur
        $user = $this->getUser();

        return $this->render('devis/Demande.html.twig', [
            'modeles' => $modeles,
            'user' => $user,
        ]);
    }

    #[Route('/voir-devis/{id}', name: 'app_voir_devis')]
    public function voirDevis(Modeles $modeles): Response
    {
        $user = $this->getUser();

        return $this->render('devis/index.html.twig', [
            'modeles' => $modeles,
            'user' => $user,
        ]);
    }

    #[Route('/premium/{id}', name: 'app_premium')]
    public function premium(ModelesRepository $modelesRepository, int $id): Response
    {
        $modeles = $modelesRepository->find($id);
        if (!$modeles) {
            throw $this->createNotFoundException('Modèle non trouvé.');
        }
    
        return $this->render('devis/premium.html.twig', [
            'modeles' => $modeles,
        ]);
    }
    
    #[Route('/calculer-devis/{id}', name: 'app_calculer_devis', methods: ['POST'])]
    public function calculerDevis(Request $request, ModelesRepository $modelesRepository, int $id): Response
    {
        // Récupérer le modèle par ID
        $model = $modelesRepository->find($id);
        if (!$model) {
            throw $this->createNotFoundException('Modèle introuvable.');
        }
    
        // Récupérer et convertir le prix de base
        $basePrice = $model->getPrix();
        $basePriceFloat = floatval($basePrice); // Conversion en float
        
        // Vérifier que la conversion a réussi et que le prix est valide
        if ($basePriceFloat <= 0) {
            throw $this->createNotFoundException('Le prix de base du modèle est invalide.');
        }
    
        // Récupérer les données du formulaire
        $selectedAccessories = $request->get('accessories', []);
        $selectedModifications = $request->get('modifications', []);
        $selectedColor = $request->get('color', null);
    
        // Définir les prix des options
        $accessoryPrices = [
            'GPS' => 500,
            'Caméra de recul' => 350,
            'Sièges chauffants' => 600,
            'Système audio premium' => 800,
            'Toit ouvrant panoramique' => 1000,
            'Jantes en alliage' => 700,
            'Système d\'assistance au stationnement' => 400,
            'Éclairage intérieur LED' => 150,
            'Chargeur sans fil' => 200,
            'Système de navigation avancé' => 900,
        ];
    
        $modificationPrices = [
            'Peinture auto' => 300,
            'Changement de pneus' => 200,
            'Mise à jour du moteur' => 1200,
            'Rénovation intérieure' => 800,
            'Modification de l\'échappement' => 600,
            'Installation de lumières LED' => 250,
            'Amélioration de la suspension' => 700,
            'Système audio amélioré' => 900,
            'Teintage des vitres' => 150,
            'Ajout d\'un kit aérodynamique' => 1000,
        ];
    
        // Calculer le prix total
        $totalPrice = $basePriceFloat; // Prix de base
    
        // Ajouter le prix des accessoires sélectionnés
        foreach ($selectedAccessories as $accessory) {
            if (isset($accessoryPrices[$accessory])) {
                $totalPrice += $accessoryPrices[$accessory];
            }
        }
    
        // Ajouter le prix des modifications sélectionnées
        foreach ($selectedModifications as $modification) {
            if (isset($modificationPrices[$modification])) {
                $totalPrice += $modificationPrices[$modification];
            }
        }
    
        // Ajouter le prix pour la couleur si sélectionnée
        if ($selectedColor) {
            $totalPrice += 1500; // Prix fixe pour la couleur
        }
    
        // Renvoyer la vue avec les données calculées
        return $this->render('devis/quote.html.twig', [
            'modeles' => $model,
            'totalPrice' => $totalPrice,
            'selectedAccessories' => $selectedAccessories,
            'selectedModifications' => $selectedModifications,
            'selectedColor' => $selectedColor,
            'user' => $this->getUser(),
        ]);
    }
    
}
