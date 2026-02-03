<?php

namespace App\Repository;

use App\Entity\Repair;
use App\Entity\Vehicule;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Repair>
 *
 * @method Repair|null find($id, $lockMode = null, $lockVersion = null)
 * @method Repair|null findOneBy(array $criteria, array $orderBy = null)
 * @method Repair[]    findAll()
 * @method Repair[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RepairRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Repair::class);
    }

    public function findByTechnician($technician)
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.technician = :technician')
            ->setParameter('technician', $technician)
            ->orderBy('r.repairDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByVehicule($vehicule)
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.vehicule = :vehicule')
            ->setParameter('vehicule', $vehicule)
            ->orderBy('r.repairDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find repairs by user's reservations
     */
    public function findByUserReservations(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.reservation', 'res')
            ->andWhere('res.user = :user')
            ->setParameter('user', $user)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function save(Repair $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Repair $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
