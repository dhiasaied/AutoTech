<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Paiement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/add-to-cart/{id}', name: 'add_to_cart')]
    public function addToCart($id, SessionInterface $session): Response
    {
        $product = $this->entityManager->getRepository(Product::class)->find($id);

        if (!$product) {
            $this->addFlash('error', 'Produit introuvable !');
            return $this->redirectToRoute('app_cart');
        }

        $cart = $session->get('cart', []);
        $cart[] = [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'category' => $product->getCategory(),
            'imagePath' => $product->getImagePath(),
            'price' => $product->getPrice(),
            'quantity' => 1,
        ];

        $session->set('cart', $cart);
        $this->addFlash('success', 'Produit ajouté au panier.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart', name: 'app_cart')]
    public function index(Request $request): Response
    {
        $cart = $request->getSession()->get('cart', []);
        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
        ]);
    }

    #[Route('/cart/update-item', name: 'update_cart_item', methods: ['POST'])]
    public function updateCartItem(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $cart = $request->getSession()->get('cart', []);

        if (isset($data['index'], $data['quantity']) && isset($cart[$data['index']])) {
            $cart[$data['index']]['quantity'] = (int) $data['quantity'];
            $request->getSession()->set('cart', $cart);
            return new JsonResponse(['success' => true]);
        }

        return new JsonResponse(['success' => false], 400);
    }

    #[Route('/cart/update-before-checkout', name: 'update_cart_before_checkout', methods: ['POST'])]
    public function updateCartBeforeCheckout(Request $request): JsonResponse
    {
        $session = $request->getSession();
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['items'])) {
            // Log the cart data
            error_log('Cart data before checkout: ' . print_r($data['items'], true));
            
            // Update the session cart
            $session->set('cart', $data['items']);
            
            // Verify the cart was updated
            $updatedCart = $session->get('cart', []);
            error_log('Updated cart in session: ' . print_r($updatedCart, true));
            
            return $this->json(['success' => true]);
        }
        
        error_log('Invalid cart data received: ' . print_r($data, true));
        return $this->json(['success' => false, 'message' => 'Invalid cart data']);
    }

    #[Route('/cart/remove/{index}', name: 'remove_from_cart')]
    public function removeFromCart(Request $request, $index): Response
    {
        $cart = $request->getSession()->get('cart', []);

        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart); // Reindex
            $request->getSession()->set('cart', $cart);
            $this->addFlash('success', 'Article supprimé du panier.');
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/payment/create', name: 'payment_create', methods: ['POST'])]
    public function createPayment(Request $request): Response
    {
        $itemsJson = $request->request->get('items');
        $items = $itemsJson ? json_decode($itemsJson, true) : [];

        if (!$items || !is_array($items)) {
            $this->addFlash('error', 'Données de paiement invalides.');
            return $this->redirectToRoute('app_cart');
        }

        $total = (float) $request->request->get('total');
        $paymentStatus = $request->request->get('paymentStatus');

        foreach ($items as $itemData) {
            $paiementItem = new Paiement();
            $paiementItem->setName($itemData['name']);
            $paiementItem->setQuantity((int) $itemData['quantity']);
            $paiementItem->setPrice((float) $itemData['price']);
            $paiementItem->setTotalPrice((float) $itemData['totalPrice']);
            $paiementItem->setTotal($total);
            $paiementItem->setPaymentStatus($paymentStatus);

            $this->entityManager->persist($paiementItem);
        }

        $this->entityManager->flush();

        $this->addFlash('success', 'Paiement enregistré avec succès.');
        return $this->redirectToRoute('app_user'); // Remplace par ta route utilisateur réelle
    }

    #[Route('/payment/full', name: 'app_fullPaiement', methods: ['GET'])]
    public function showPayments(): Response
    {
        $paiements = $this->entityManager->getRepository(Paiement::class)->findAll();

        return $this->render('cart/showpaiement.html.twig', [
            'paiements' => $paiements,
        ]);
    }
}
