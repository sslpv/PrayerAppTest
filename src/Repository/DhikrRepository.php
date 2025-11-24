<?php

namespace App\Repository;

use App\Entity\Dhikr;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Dhikr>
 */
class DhikrRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dhikr::class);
    }

    /**
     * Trouve ou crée un Dhikr pour un utilisateur, un type et une date
     */
    public function findOrCreateForUserTypeAndDate(User $user, string $dhikrType, \DateTimeImmutable $date): Dhikr
    {
        $dhikr = $this->findOneBy([
            'user' => $user,
            'dhikrType' => $dhikrType,
            'date' => $date
        ]);

        if (!$dhikr) {
            $dhikr = new Dhikr();
            $dhikr->setUser($user);
            $dhikr->setDhikrType($dhikrType);
            $dhikr->setDate($date);
        }

        return $dhikr;
    }

    /**
     * Récupère tous les dhikrs d'aujourd'hui pour un utilisateur
     */
    public function findTodayForUser(User $user): array
    {
        $today = new \DateTimeImmutable('today');

        return $this->createQueryBuilder('d')
            ->andWhere('d.user = :user')
            ->andWhere('d.date = :today')
            ->setParameter('user', $user)
            ->setParameter('today', $today)
            ->orderBy('d.dhikrType', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les dhikrs récents pour un utilisateur
     */
    public function findRecentForUser(User $user, int $limit = 30): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.user = :user')
            ->setParameter('user', $user)
            ->orderBy('d.date', 'DESC')
            ->addOrderBy('d.dhikrType', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule le total de dhikrs pour un utilisateur sur une période
     */
    public function getTotalCountForUser(User $user, int $days = 30): int
    {
        $startDate = new \DateTimeImmutable("-{$days} days");

        $result = $this->createQueryBuilder('d')
            ->select('SUM(d.count) as total')
            ->andWhere('d.user = :user')
            ->andWhere('d.date >= :startDate')
            ->setParameter('user', $user)
            ->setParameter('startDate', $startDate)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) ($result ?? 0);
    }
}
