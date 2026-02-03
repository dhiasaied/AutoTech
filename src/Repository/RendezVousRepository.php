<?php

// src/Repository/RendezVousRepository.php
namespace App\Repository;

use App\Entity\RendezVous;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<RendezVous>
 *
 * @method RendezVous|null find($id, $lockMode = null, $lockVersion = null)
 * @method RendezVous|null findOneBy(array $criteria, array $orderBy = null)
 * @method RendezVous[]    findAll()
 * @method RendezVous[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RendezVousRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RendezVous::class);
    }

    public function save(RendezVous $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(RendezVous $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Trouver tous les événements dans une plage de dates.
     *
     * @param \DateTimeInterface $startDate
     * @param \DateTimeInterface $endDate
     * @return RendezVous[] Liste des événements
     */
    public function findByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.startDate >= :startDate')
            ->andWhere('e.endDate <= :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver un événement par son statut.
     *
     * @param string $status
     * @return RendezVous[] Liste des événements avec le statut spécifié
     */
    public function findByStatus(string $status)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver un événement par son titre.
     *
     * @param string $title
     * @return RendezVous[] Liste des événements avec le titre spécifié
     */
    public function findByTitle(string $title)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.title LIKE :title')
            ->setParameter('title', '%' . $title . '%')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver tous les événements triés par date de création.
     *
     * @return RendezVous[] Liste des événements triés par date de création
     */
    public function findAllOrderedByCreationDate()
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver un événement par son ID.
     *
     * @param int $id
     * @return RendezVous|null L'événement avec l'ID spécifié
     */
    public function findOneById(int $id): ?RendezVous
    {
        return $this->find($id);
    }

    /**
     * Trouver tous les événements qui sont en cours.
     *
     * @return RendezVous[] Liste des événements en cours
     */
    public function findOngoingEvents()
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.status = :status')
            ->setParameter('status', 'Ongoing')
            ->getQuery()
            ->getResult();
    }

    public function findByMonth(int $month, int $year): array
    {
        $startDate = new \DateTime("$year-$month-01");
        $endDate = clone $startDate;
        $endDate->modify('last day of this month');

        return $this->createQueryBuilder('r')
            ->where('r.date BETWEEN :start AND :end')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function findByDate(string $date): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.date = :date')
            ->setParameter('date', $date)
            ->getQuery()
            ->getResult();
    }
}

