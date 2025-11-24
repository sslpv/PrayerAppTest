<?php

namespace App\Repository;

use App\Entity\IslamicEvent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<IslamicEvent>
 */
class IslamicEventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IslamicEvent::class);
    }

    /**
     * Récupère les événements à venir
     */
    public function findUpcoming(int $limit = 10): array
    {
        $today = new \DateTimeImmutable('today');

        return $this->createQueryBuilder('e')
            ->andWhere('e.eventDate >= :today')
            ->setParameter('today', $today)
            ->orderBy('e.eventDate', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les événements d'aujourd'hui
     */
    public function findToday(): array
    {
        $today = new \DateTimeImmutable('today');

        return $this->createQueryBuilder('e')
            ->andWhere('e.eventDate = :today')
            ->setParameter('today', $today)
            ->orderBy('e.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les événements par mois
     */
    public function findByMonth(int $year, int $month): array
    {
        $startDate = new \DateTimeImmutable("$year-$month-01");
        $endDate = $startDate->modify('last day of this month');

        return $this->createQueryBuilder('e')
            ->andWhere('e.eventDate >= :startDate')
            ->andWhere('e.eventDate <= :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->orderBy('e.eventDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les événements par type
     */
    public function findByType(string $type): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.eventType = :type')
            ->setParameter('type', $type)
            ->orderBy('e.eventDate', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
