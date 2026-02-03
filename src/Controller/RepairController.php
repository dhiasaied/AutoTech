<?php

namespace App\Controller;

use App\Entity\Repair;
use App\Entity\User;
use App\Entity\Reservation;
use App\Repository\RepairRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/repair')]
class RepairController extends AbstractController
{
    #[Route('/', name: 'app_repair_index', methods: ['GET'])]
    #[IsGranted('ROLE_TECHNICIAN')]
    public function index(Request $request, ReservationRepository $reservationRepository, RepairRepository $repairRepository): Response
    {
        $date = $request->query->get('date');
        $processedReservations = [];
        
        if ($date) {
            $startDate = new \DateTime($date);
            $endDate = (new \DateTime($date))->modify('+1 day');
            
            // Get reservations created on the selected date (for pending requests)
            $reservations = $reservationRepository->createQueryBuilder('r')
                ->where('r.createdAt >= :start')
                ->andWhere('r.createdAt < :end')
                ->setParameter('start', $startDate)
                ->setParameter('end', $endDate)
                ->getQuery()
                ->getResult();

            // Get repairs processed on the selected date
            $repairs = $repairRepository->createQueryBuilder('r')
                ->where('r.createdAt >= :start')
                ->andWhere('r.createdAt < :end')
                ->setParameter('start', $startDate)
                ->setParameter('end', $endDate)
                ->getQuery()
                ->getResult();

            // Add reservations from repairs that were processed on this date
            foreach ($repairs as $repair) {
                $reservation = $repair->getReservation();
                if (!in_array($reservation, $reservations)) {
                    $reservations[] = $reservation;
                }
            }
        } else {
            // If no date selected, get all reservations
            $reservations = $reservationRepository->findAll();
            $repairs = $repairRepository->findAll();
        }

        // Build the processed reservations array
        foreach ($repairRepository->findAll() as $repair) {
            $processedReservations[$repair->getReservation()->getId()] = $repair->getStatus();
        }

        return $this->render('repair/index.html.twig', [
            'reservations' => $reservations,
            'processedReservations' => $processedReservations,
        ]);
    }

    #[Route('/{id}/approve', name: 'app_repair_approve', methods: ['POST'])]
    #[IsGranted('ROLE_TECHNICIAN')]
    public function approve(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        $description = $request->request->get('description');
        $appointmentDate = $request->request->get('appointment_date');
        
        $repair = new Repair();
        $repair->setReservation($reservation);
        $repair->setStatus('approved');
        $repair->setDescription($description);
        $repair->setTechnician($this->getUser());
        $repair->setCreatedAt(new \DateTimeImmutable());
        
        if ($appointmentDate) {
            $repair->setAppointmentDate(new \DateTimeImmutable($appointmentDate));
        }
        
        $entityManager->persist($repair);
        $entityManager->flush();

        $this->addFlash('success', 'Repair request has been approved.');
        
        return $this->redirectToRoute('app_repair_history', ['userId' => $reservation->getUser()->getId()]);
    }

    #[Route('/{id}/reject', name: 'app_repair_reject', methods: ['POST'])]
    #[IsGranted('ROLE_TECHNICIAN')]
    public function reject(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        $reason = $request->request->get('reason');
        
        $repair = new Repair();
        $repair->setReservation($reservation);
        $repair->setStatus('rejected');
        $repair->setDescription($reason);
        $repair->setTechnician($this->getUser());
        $repair->setCreatedAt(new \DateTimeImmutable());
        
        $entityManager->persist($repair);
        $entityManager->flush();

        $this->addFlash('info', 'Repair request has been rejected.');
        
        return $this->redirectToRoute('app_repair_history', ['userId' => $reservation->getUser()->getId()]);
    }

    #[Route('/history/{userId}', name: 'app_repair_history', methods: ['GET'])]
    public function history(
        Request $request,
        RepairRepository $repairRepository,
        EntityManagerInterface $entityManager,
        ?int $userId = null
    ): Response {
        $date = $request->query->get('date');
        
        if ($userId) {
            // If userId is provided, show repairs for that specific user
            $userRepository = $entityManager->getRepository(User::class);
            $user = $userRepository->find($userId);
            if (!$user) {
                throw $this->createNotFoundException('User not found');
            }
        } else {
            // If no userId, check if user is logged in
            $user = $this->getUser();
            if (!$user) {
                return $this->redirectToRoute('app_login');
            }
        }

        // Create query builder
        $queryBuilder = $repairRepository->createQueryBuilder('r')
            ->leftJoin('r.reservation', 'res')
            ->andWhere('res.user = :user')
            ->setParameter('user', $user);

        // Add date filter if date is provided
        if ($date) {
            $startDate = new \DateTime($date);
            $endDate = (new \DateTime($date))->modify('+1 day');
            
            $queryBuilder
                ->andWhere('r.createdAt >= :start')
                ->andWhere('r.createdAt < :end')
                ->setParameter('start', $startDate)
                ->setParameter('end', $endDate);
        }

        // Order by creation date
        $queryBuilder->orderBy('r.createdAt', 'DESC');
        
        // Get results
        $repairs = $queryBuilder->getQuery()->getResult();

        return $this->render('repair/history.html.twig', [
            'repairs' => $repairs,
            'selectedDate' => $date
        ]);
    }
}
