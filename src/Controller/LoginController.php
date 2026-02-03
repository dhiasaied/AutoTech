<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function index(AuthenticationUtils $authenticationUtils): Response
    {
        // Get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // Last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('login/index.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // This method can be empty - it will be intercepted by the logout key on your firewall
    }

    #[Route('/session-test', name: 'app_session_test')]
    public function sessionTest(SessionInterface $session): Response
    {
        // Check if user is authenticated
        $isAuthenticated = $this->isGranted('IS_AUTHENTICATED_FULLY');
        
        // Get current user
        $user = $this->getUser();
        
        // Get session information
        $sessionId = $session->getId();
        $sessionName = $session->getName();
        
        return $this->render('login/session_test.html.twig', [
            'isAuthenticated' => $isAuthenticated,
            'user' => $user,
            'sessionId' => $sessionId,
            'sessionName' => $sessionName,
        ]);
    }
}
