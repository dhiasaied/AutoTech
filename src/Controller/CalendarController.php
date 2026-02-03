<?php

namespace App\Controller;

use App\Entity\RendezVous;
use App\Repository\RendezVousRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/back/calendrier')]
class CalendarController extends AbstractController
{
    #[Route('/visite', name: 'app_calendrier_visite')]
    public function index(Request $request, RendezVousRepository $repository): Response
    {
        // Récupérer le mois et l'année de la requête ou utiliser la date actuelle
        $month = $request->query->getInt('month', (int)date('m'));
        $year = $request->query->getInt('year', (int)date('Y'));

        // Créer la date du premier jour du mois
        $firstDayOfMonth = new \DateTime("$year-$month-01");
        $monthName = $firstDayOfMonth->format('F');
        
        // Calculer le premier jour de la semaine du mois
        $firstDayOfWeek = (int)$firstDayOfMonth->format('N') - 1; // 0 pour Lundi, 6 pour Dimanche
        
        // Calculer le nombre de jours dans le mois
        $daysInMonth = (int)$firstDayOfMonth->format('t');
        
        // Créer le tableau des semaines
        $calendarWeeks = [];
        $currentDay = 1;
        
        // Récupérer tous les rendez-vous du mois
        $rendezVous = $repository->findByMonth($month, $year);
        $unavailableDates = [];
        $unavailableCreneaux = [];
        $allCreneaux = [
            '08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00',
            '11:00 - 12:00', '12:00 - 13:00', '13:00 - 14:00',
            '14:00 - 15:00', '15:00 - 16:00', '16:00 - 17:00'
        ];
        
        foreach ($rendezVous as $rdv) {
            // Convertir la date en objet DateTime
            $date = \DateTime::createFromFormat('Y-m-d', $rdv->getDate());
            if ($date) {
                $dateKey = $date->format('Y-m-d');
                if (!isset($unavailableCreneaux[$dateKey])) {
                    $unavailableCreneaux[$dateKey] = [];
                }
                $unavailableCreneaux[$dateKey][$rdv->getCreneau()] = true;
                
                // Une date n'est indisponible que si tous les créneaux sont pris
                if (count($unavailableCreneaux[$dateKey]) === count($allCreneaux)) {
                    $unavailableDates[$dateKey] = true;
                }
            }
        }
        
        // Remplir les semaines
        while ($currentDay <= $daysInMonth) {
            $week = [];
            
            // Ajouter les jours vides au début du mois
            if ($currentDay === 1) {
                for ($i = 0; $i < $firstDayOfWeek; $i++) {
                    $week[] = ['date' => '', 'isUnavailable' => true];
                }
            }
            
            // Ajouter les jours du mois
            while (count($week) < 7 && $currentDay <= $daysInMonth) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $currentDay);
                $week[] = [
                    'date' => $currentDay,
                    'isUnavailable' => isset($unavailableDates[$date]),
                    'creneaux' => $unavailableCreneaux[$date] ?? []
                ];
                $currentDay++;
            }
            
            // Compléter la dernière semaine avec des jours vides si nécessaire
            while (count($week) < 7) {
                $week[] = ['date' => '', 'isUnavailable' => true];
            }
            
            $calendarWeeks[] = $week;
        }

        return $this->render('calendar/custom.html.twig', [
            'monthName' => $monthName,
            'currentYear' => $year,
            'currentMonth' => $month,
            'calendarWeeks' => $calendarWeeks
        ]);
    }

    #[Route('/creneaux-disponibles/{date}', name: 'app_creneaux_disponibles', methods: ['GET'])]
    public function getCreneauxDisponibles(string $date, RendezVousRepository $repository): Response
    {
        $dateObj = new \DateTime($date);
        $rendezVous = $repository->findByDate($dateObj);
        
        $creneauxIndisponibles = array_map(function($rdv) {
            return $rdv->getCreneau();
        }, $rendezVous);

        return $this->json([
            'creneauxIndisponibles' => $creneauxIndisponibles
        ]);
    }

    #[Route('/save-event', name: 'save_event', methods: ['POST'])]
    public function saveEvent(Request $request, EntityManagerInterface $entityManager): Response
    {
        try {
            if (!$request->isXmlHttpRequest()) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Requête invalide'
                ], 400);
            }

            $user = $this->getUser();
            if (!$user) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Vous devez être connecté pour prendre un rendez-vous'
                ], 401);
            }

            $data = json_decode($request->getContent(), true);
            if (!$data) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Données JSON invalides'
                ], 400);
            }

            if (!isset($data['date']) || !isset($data['creneau'])) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Données manquantes: date ou créneau'
                ], 400);
            }

            // Liste de tous les créneaux possibles
            $allCreneaux = [
                '08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00',
                '11:00 - 12:00', '12:00 - 13:00', '13:00 - 14:00',
                '14:00 - 15:00', '15:00 - 16:00', '16:00 - 17:00'
            ];

            // Récupérer tous les rendez-vous pour cette date
            $takenCreneaux = $entityManager->getRepository(RendezVous::class)->findBy([
                'date' => $data['date']
            ]);

            // Créer une liste des créneaux déjà pris
            $takenCreneauxList = array_map(function($rdv) {
                return $rdv->getCreneau();
            }, $takenCreneaux);

            // Cas 1: Vérifier si le créneau spécifique est déjà pris
            if (in_array($data['creneau'], $takenCreneauxList)) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Cette heure est indisponible ❌⏰'
                ], 409);
            }

            // Cas 2: Vérifier si tous les créneaux sont pris
            $availableCreneaux = array_diff($allCreneaux, $takenCreneauxList);
            if (empty($availableCreneaux)) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Journée complète'
                ], 409);
            }

            // Cas 3: Créneau disponible - Créer le nouveau rendez-vous
            $rendezVous = new RendezVous();
            $rendezVous->setDate($data['date']);
            $rendezVous->setCreneau($data['creneau']);
            $rendezVous->setUser($user);
            $rendezVous->setMessage("Bienvenue Monsieur dans notre atelier Auto Tech 🚗🔧😊 !\nNous sommes ravis de vous accueillir 🤝");
            $rendezVous->setDisponible(false);

            try {
                $entityManager->persist($rendezVous);
                $entityManager->flush();
            } catch (\Exception $e) {
                error_log('Erreur lors de la persistance: ' . $e->getMessage());
                return $this->json([
                    'status' => 'error',
                    'message' => 'Erreur lors de l\'enregistrement dans la base de données'
                ], 500);
            }

            return $this->json([
                'status' => 'success',
                'message' => 'Bienvenue Monsieur dans notre atelier Auto Tech 🚗🔧😊 !\nNous sommes ravis de vous accueillir 🤝'
            ], 200);
        } catch (\Exception $e) {
            error_log('Erreur lors de l\'enregistrement du rendez-vous: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            
            return $this->json([
                'status' => 'error',
                'message' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/event/delete/{id}', name: 'delete_event')]
    public function deleteEvent(RendezVous $rendezVous, EntityManagerInterface $entityManager): Response
    {
        if ($rendezVous->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer ce rendez-vous.');
        }

        $entityManager->remove($rendezVous);
        $entityManager->flush();

        return $this->json(['status' => 'success']);
    }

    #[Route('/get-events', name: 'get_events', methods: ['GET'])]
    public function getEvents(RendezVousRepository $rendezVousRepository): Response
    {
        $events = $rendezVousRepository->findAll();
        $formattedEvents = [];

        foreach ($events as $rdv) {
            // Convertir la date en objet DateTime
            $date = \DateTime::createFromFormat('Y-m-d', $rdv->getDate());
            if (!$date) {
                continue; // Skip si la date n'est pas valide
            }

            $formattedEvents[] = [
                'title' => 'Rendez-vous',
                'start' => $date->format('Y-m-d'),
                'url' => '#'
            ];
        }

        return $this->json($formattedEvents);
    }
}
