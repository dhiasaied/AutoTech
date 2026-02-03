<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Repair;
use App\Entity\Reservation;
use App\Entity\RendezVous;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\UserProfileType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[Route('/back')]
class UserController extends AbstractController
{
    #[Route('/users/{id}/role', name: 'app_user_role_update', methods: ['POST'])]
    public function updateRole(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('update-role-' . $user->getId(), $submittedToken)) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_users');
        }

        $role = $request->request->get('role');
        
        // Validate role
        if (!in_array($role, ['ROLE_USER', 'ROLE_TECHNICIAN'])) {
            $this->addFlash('error', 'Rôle invalide.');
            return $this->redirectToRoute('app_users');
        }

        // Update user role
        $user->setRoles([$role]);
        $entityManager->flush();

        $this->addFlash('success', 'Le rôle a été mis à jour avec succès.');
        return $this->redirectToRoute('app_users');
    }

    #[Route('/users/{id}/delete', name: 'app_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('delete-user-' . $user->getId(), $submittedToken)) {
            return new Response('Invalid token', Response::HTTP_FORBIDDEN);
        }

        try {
            // 1. Delete rendez-vous associated with this user
            $rendezVous = $entityManager->getRepository(RendezVous::class)->findBy(['user' => $user]);
            foreach ($rendezVous as $rdv) {
                $entityManager->remove($rdv);
            }
            
            // 2. Find all reservations for this user
            $reservations = $entityManager->getRepository(Reservation::class)->findBy(['user' => $user]);
            
            foreach ($reservations as $reservation) {
                // 2a. Delete repairs associated with each reservation
                $repairs = $entityManager->getRepository(Repair::class)->findBy(['reservation' => $reservation]);
                foreach ($repairs as $repair) {
                    $entityManager->remove($repair);
                }
                
                // 2b. Then delete the reservation
                $entityManager->remove($reservation);
            }
            
            // 3. Finally delete the user
            $entityManager->remove($user);
            $entityManager->flush();

            $this->addFlash('success', 'Utilisateur supprimé avec succès.');
        } catch (\Exception $e) {
            // Log the actual error message
            $this->addFlash('error', 'Erreur: ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_users');
    }

    #[Route('/user', name: 'app_user')]
    public function profile(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = $this->getUser();
        if (!$user) {
            throw new AccessDeniedException('Vous devez être connecté pour accéder à cette page.');
        }

        $form = $this->createForm(UserProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $currentPassword = $form->get('currentPassword')->getData();
            $newPassword = $form->get('newPassword')->getData();

            // If user wants to change password
            if ($newPassword) {
                if (!$currentPassword) {
                    $this->addFlash('error', 'Veuillez entrer votre mot de passe actuel pour le modifier.');
                    return $this->redirectToRoute('app_user');
                }

                // Verify current password
                if (!$passwordHasher->isPasswordValid($user, $currentPassword)) {
                    $this->addFlash('error', 'Le mot de passe actuel est incorrect.');
                    return $this->redirectToRoute('app_user');
                }

                // Hash new password
                $hashedPassword = $passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);
            }

            $entityManager->flush();
            $this->addFlash('success', 'Votre profil a été mis à jour avec succès.');
            return $this->redirectToRoute('app_user');
        }

        return $this->render('user/profile.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
