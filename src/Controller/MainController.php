<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Service;
use App\Entity\Modeles;
use App\Entity\Gallery;
use App\Entity\Reservation;
use App\Entity\Contact;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_main')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all products, services, models, and gallery items from the database
        $products = $entityManager->getRepository(Product::class)->findAll();
        $services = $entityManager->getRepository(Service::class)->findAll();
        $modeles = $entityManager->getRepository(Modeles::class)->findAll();
        $galleryItems = $entityManager->getRepository(Gallery::class)->findAll();

        // Pass the data to the view
        return $this->render('main/index.html.twig', [
            'controller_name' => 'MainController',
            'products' => $products,
            'services' => $services,
            'modeles' => $modeles,
            'galleryItems' => $galleryItems,
        ]);
    }

    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function contact(Request $request, EntityManagerInterface $entityManager): Response
    {
        // If user is admin, show the contact list
        if ($this->isGranted('ROLE_ADMIN')) {
            $contacts = $entityManager->getRepository(Contact::class)->findAll();
            return $this->render('main/admin_contact.html.twig', [
                'contacts' => $contacts,
            ]);
        }

        // For non-admin users, show the contact form
        if ($request->isMethod('POST')) {
            // Get the current user
            $user = $this->getUser();
            if (!$user) {
                $this->addFlash('error', 'You must be logged in to send a message.');
                return $this->redirectToRoute('app_login');
            }

            // Get the message from the form
            $message = $request->request->get('message');

            // Validate message
            if (!$message) {
                $this->addFlash('error', 'Please enter your message.');
                return $this->redirectToRoute('app_contact');
            }

            // Create a new Contact entity
            $contact = new Contact();
            $contact->setName($user->getFirstName() . ' ' . $user->getLastName());
            $contact->setEmail($user->getEmail());
            $contact->setMessage($message);
            $contact->setDate(new \DateTime());

            // Persist and flush the data
            $entityManager->persist($contact);
            $entityManager->flush();

            // Success message
            $this->addFlash('success', 'Your message has been sent successfully!');
            return $this->redirectToRoute('app_contact');
        }

        // Get user's previous messages and responses
        $userMessages = [];
        if ($this->getUser()) {
            // Get messages by user's email
            $userMessages = $entityManager->getRepository(Contact::class)->findBy([
                'email' => $this->getUser()->getEmail()
            ], ['date' => 'DESC']);
        }

        // Render the contact form page
        return $this->render('main/contact_form.html.twig', [
            'userMessages' => $userMessages
        ]);
    }

    #[Route('/contact/response/{id}', name: 'app_contact_response', methods: ['POST'])]
    public function contactResponse(Request $request, EntityManagerInterface $entityManager, int $id): Response
    {
        // Check if user is logged in
        if (!$this->getUser()) {
            $this->addFlash('error', 'Vous devez être connecté pour répondre aux messages.');
            return $this->redirectToRoute('app_login');
        }

        $contact = $entityManager->getRepository(Contact::class)->find($id);
        if (!$contact) {
            $this->addFlash('error', 'Message non trouvé.');
            return $this->redirectToRoute('app_contact_list');
        }

        $response = $request->request->get('response');
        if (!$response) {
            $this->addFlash('error', 'La réponse ne peut pas être vide.');
            return $this->redirectToRoute('app_contact_list');
        }

        $contact->setResponse($response);
        $contact->setResponseDate(new \DateTime());
        $entityManager->flush();

        $this->addFlash('success', 'Réponse envoyée avec succès.');
        return $this->redirectToRoute('app_contact_list');
    }

    #[Route('/user', name: 'app_user')]
    public function user(Request $request, EntityManagerInterface $entityManager): Response
    {
        $products = $entityManager->getRepository(Product::class)->findAll();
        $services = $entityManager->getRepository(Service::class)->findAll();
        $modeles = $entityManager->getRepository(Modeles::class)->findAll();
        return $this->render('main/user.html.twig', [
            'products' => $products,
            'services' => $services,
            'modeles' => $modeles,
        ]);
    }

    #[Route('/historique', name: 'app_historique')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Get the current user
        $user = $this->getUser();
        if (!$user) {
            // Redirect to login if not authenticated
            return $this->redirectToRoute('app_login');
        }

        // Retrieve only the current user's reservations
        $reservations = $entityManager->getRepository(Reservation::class)->findBy([
            'user' => $user
        ], ['dateMiseEnCirculation' => 'DESC']); // Sort by date in descending order

        // Pass reservation data to the view
        return $this->render('main/historique.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/FormGallery', name: 'app_gallery')]
    public function gallery(Request $request, EntityManagerInterface $entityManager): Response
    {
        $gallery = new Gallery();

        // Handle form submission
        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $category = $request->request->get('category');
            $imageFile = $request->files->get('image');

            // Validate required fields
            if (empty($title) || empty($description) || empty($category) || !$imageFile) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_gallery');
            }

            // Generate a unique filename for the uploaded image
            $newFilename = uniqid() . '.' . $imageFile->guessExtension();
            $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

            try {
                // Move the file to the upload directory
                $imageFile->move($uploadDirectory, $newFilename);
            } catch (FileException $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de l\'upload de l\'image.');
                return $this->redirectToRoute('app_gallery');
            }

            // Set the gallery entity data
            $gallery->setTitle($title);
            $gallery->setDescription($description);
            $gallery->setImagePath('uploads/' . $newFilename);
            $gallery->setCategory($category);

            // Persist and save gallery item
            $entityManager->persist($gallery);
            $entityManager->flush();

            $this->addFlash('success', 'Galerie soumise avec succès.');
            return $this->redirectToRoute('app_gallery');
        }

        // Render gallery form page
        return $this->render('main/gallery.html.twig');
    }

    #[Route('/reservations', name: 'app_reservation')]
    #[IsGranted('ROLE_USER')]
    public function reservation(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Option 2 : Utiliser une variable d'environnement
        $carteGriseDirectory = $_ENV['CART_GRISE_DIRECTORY'] ?? $this->getParameter('kernel.project_dir') . '/public/uploads/carte_grise';

        // Vérifier si le formulaire a été soumis
        if ($request->isMethod('POST')) {
            // Vérifier que l'utilisateur est connecté
            $user = $this->getUser();
            if (!$user) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Vous devez être connecté pour effectuer une réservation.'
                ], 401);
            }

            try {
                // Créer une nouvelle instance de Reservation
                $reservation = new Reservation();

                // Associer l'utilisateur connecté à la réservation
                $reservation->setUser($user);

                // Récupérer les données du formulaire et les assigner à l'entité Reservation
                $reservation->setImmatriculation($request->request->get('registrationNumber'));
                $reservation->setMarque($request->request->get('vehicleBrand'));
                $reservation->setModele($request->request->get('vehicleModel'));
                $reservation->setNumeroSerie($request->request->get('vehicleSerialNumber'));
                $reservation->setTypeVehicule($request->request->get('vehicleType'));
                $reservation->setDateMiseEnCirculation(new \DateTime($request->request->get('dateOfCirculation')));
                $reservation->setNomPrenomProprietaire($request->request->get('ownerName'));
                $reservation->setAdresseProprietaire($request->request->get('ownerAddress'));

                // Set default values for removed fields
                $reservation->setPoidsVide(0.0);  // Default value for poids vide
                $reservation->setPtac(0.0);       // Default value for PTAC
                $reservation->setDateEmission(new \DateTime());  // Current date for date d'émission
                $reservation->setDureeValidite(0); // Default value for durée de validité

                // Gérer le téléchargement des fichiers (carte grise recto et verso)
                $carteGriseRecto = $request->files->get('carteGriseRecto');
                $carteGriseVerso = $request->files->get('carteGriseVerso');

                // Gérer l'upload du recto de la carte grise
                if ($carteGriseRecto) {
                    $carteGriseRectoFileName = uniqid() . '.' . $carteGriseRecto->getClientOriginalExtension();
                    $carteGriseRecto->move($carteGriseDirectory, $carteGriseRectoFileName);
                    $reservation->setCarteGriseRecto($carteGriseRectoFileName);
                }

                // Gérer l'upload du verso de la carte grise
                if ($carteGriseVerso) {
                    $carteGriseVersoFileName = uniqid() . '.' . $carteGriseVerso->getClientOriginalExtension();
                    $carteGriseVerso->move($carteGriseDirectory, $carteGriseVersoFileName);
                    $reservation->setCarteGriseVerso($carteGriseVersoFileName);
                }

                // Vérifier que l'utilisateur est bien défini avant de persister
                if (!$reservation->getUser()) {
                    throw new \Exception('L\'utilisateur n\'a pas été correctement défini pour la réservation.');
                }

                // Persister la réservation dans la base de données
                $entityManager->persist($reservation);
                $entityManager->flush();

                // Return JSON response for AJAX
                return new JsonResponse([
                    'success' => true,
                    'message' => 'Réservation enregistrée avec succès !',
                    'vehicleBrand' => $reservation->getMarque(),
                    'ownerName' => $reservation->getNomPrenomProprietaire()
                ]);

            } catch (\Exception $e) {
                // Return error response for AJAX
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de l\'enregistrement de la réservation : ' . $e->getMessage()
                ], 400);
            }
        }

        // Get user's vehicles if authenticated
        $vehicles = [];
        if ($this->getUser()) {
            $vehicles = $this->getUser()->getVehicles();
        }

        // Render the form for GET requests
        return $this->render('main/reservation.html.twig', [
            'vehicles' => $vehicles
        ]);
    }


    #[Route('/Entretien', name: 'app_Entretien')]

    public function entretien(): Response
    {
        return $this->render('main/entretin.html.twig');
    }


    #[Route('/calender', name: 'app_calender')]
    public function calender(Request $request, EntityManagerInterface $entityManager): Response
    {
        $reservations = null; // Variable to hold the search results
        
        // Process form data
        if ($request->isMethod('POST')) {
            $immatriculation = $request->request->get('immatriculation');
            $nomPrenomProprietaire = $request->request->get('nomPrenomProprietaire');
            
            // Search for the reservations with the given details
            $reservations = $entityManager->getRepository(Reservation::class)->findBy([
                'immatriculation' => $immatriculation,
                'nomPrenomProprietaire' => $nomPrenomProprietaire
            ]);
    
            // Pass the results to the template if needed or continue with other logic
        }
    
        return $this->render('main/calender.html.twig', [
            'reservations' => $reservations
        ]);
    }
    

    #[Route('/cars_user', name: 'app_cars_user')]
    public function carsUser(Request $request, EntityManagerInterface $entityManager): Response
    {
        $reservations = []; // Initialize the reservations array
    
        // Get parameters from the form
        $nomPrenomProprietaire = $request->query->get('nomPrenomProprietaire');
        $immatriculation = $request->query->get('immatriculation');
    
        // Fetch reservations from the database based on provided parameters
        if ($nomPrenomProprietaire && $immatriculation) {
            $reservations = $entityManager->getRepository(Reservation::class)->findBy([
                'nomPrenomProprietaire' => $nomPrenomProprietaire,
            ]);
    
            // Format the immatriculation field
            foreach ($reservations as &$reservation) {
                $reservation->formattedImmatriculation = sprintf(
                    '%s Tunisie %s',
                    substr($reservation->getImmatriculation(), 0, 3),
                    substr($reservation->getImmatriculation(), 3)
                );
            }
        }
    
        // Pass reservations to the template
        return $this->render('main/cars_user.html.twig', [
            'reservations' => $reservations,
        ]);
    }
    
    #[Route('/admin/contact-list', name: 'app_contact_list')]
    public function contactList(EntityManagerInterface $entityManager): Response
    {
        // Retrieve all contacts
        $contacts = $entityManager->getRepository(Contact::class)->findAll();

        // Pass the contacts to the view
        return $this->render('main/contact.html.twig', [
            'contacts' => $contacts,
        ]);
    }
}
