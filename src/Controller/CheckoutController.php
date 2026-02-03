<?php

namespace App\Controller;

use App\Entity\Paiement;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CheckoutController extends AbstractController
{
    #[Route('/checkout', name: 'app_checkout')]
    public function index(Request $request, Security $security): Response
    {
        $user = $security->getUser();
        if (!$user) {
            $this->addFlash('error', 'Vous devez être connecté pour effectuer un paiement.');
            return $this->redirectToRoute('app_login');
        }

        $session = $request->getSession();
        $cart = $session->get('cart', []);

        // Log the cart data
        error_log('Cart data in checkout: ' . print_r($cart, true));

        if (empty($cart)) {
            $this->addFlash('error', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart');
        }

        // Valider les éléments du panier et calculer le total
        $validCart = [];
        $total = 0;

        foreach ($cart as $item) {
            if (isset($item['name']) && isset($item['price']) && isset($item['quantity'])) {
                $validCart[] = [
                    'name' => $item['name'],
                    'price' => (float)$item['price'],
                    'quantity' => (int)$item['quantity']
                ];
                $total += $item['price'] * $item['quantity'];
            }
        }

        if (empty($validCart)) {
            $this->addFlash('error', 'Votre panier ne contient pas d\'articles valides.');
            return $this->redirectToRoute('app_cart');
        }

        return $this->render('checkout/index.html.twig', [
            'cart' => $validCart,
            'total' => $total
        ]);
    }

    #[Route('/checkout/confirm', name: 'app_checkout_confirm', methods: ['POST'])]
    public function confirmPayment(Request $request, Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = $security->getUser();
        if (!$user instanceof User) {
            return $this->json([
                'success' => false,
                'message' => 'Vous devez être connecté pour effectuer un paiement.'
            ]);
        }

        $data = json_decode($request->getContent(), true);
        $cartItems = $data['items'] ?? [];

        if (empty($cartItems)) {
            return $this->json([
                'success' => false,
                'message' => 'Votre panier est vide.'
            ]);
        }

        try {
            foreach ($cartItems as $item) {
                $paiement = new Paiement();
                $paiement->setUser($user);
                $paiement->setName($item['name']);
                $paiement->setPrice((float)$item['price']);
                $paiement->setQuantity((int)$item['quantity']);
                $paiement->setTotalPrice((float)$item['price'] * (int)$item['quantity']);
                $paiement->setPaymentStatus('completed');
                $paiement->setCreatedAt(new \DateTimeImmutable());

                $entityManager->persist($paiement);
            }

            $entityManager->flush();
            $request->getSession()->remove('cart'); // Clear the cart after successful payment

            return $this->json([
                'success' => true,
                'message' => 'Paiement effectué avec succès!',
                'redirect' => $this->generateUrl('app_main')
            ]);
        } catch (\Exception $e) {
            error_log('Error during payment: ' . $e->getMessage());
            return $this->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du paiement.'
            ]);
        }
    }
}
