<?php

namespace App\Repository;

use App\Entity\PrayerDay;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PrayerDay>
 */
class PrayerDayRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PrayerDay::class);
    }

    /**
     * Trouve ou crée un PrayerDay pour un utilisateur à une date donnée
     */
    public function findOrCreateForUserAndDate(User $user, \DateTimeImmutable $date): PrayerDay
    {
        $prayerDay = $this->findOneBy([
            'user' => $user,
            'date' => $date
        ]);

        if (!$prayerDay) {
            $prayerDay = new PrayerDay();
            $prayerDay->setUser($user);
            $prayerDay->setDate($date);
        }

        return $prayerDay;
    }

    /**
     * Récupère les derniers jours de prières pour un utilisateur
     */
    public function findRecentForUser(User $user, int $limit = 7): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.user = :user')
            ->setParameter('user', $user)
            ->orderBy('p.date', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule les statistiques de prières pour un utilisateur
     */
    public function getStatsForUser(User $user, int $days = 30): array
    {
        $startDate = new \DateTimeImmutable("-{$days} days");

        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.user = :user')
            ->andWhere('p.date >= :startDate')
            ->setParameter('user', $user)
            ->setParameter('startDate', $startDate)
            ->getQuery()
            ->getResult();

        $totalPrayers = $days * 5;
        $completedPrayers = 0;

        foreach ($qb as $prayerDay) {
            $completedPrayers += $prayerDay->getCompletedCount();
        }

        return [
            'total' => $totalPrayers,
            'completed' => $completedPrayers,
            'percentage' => $totalPrayers > 0 ? ($completedPrayers / $totalPrayers) * 100 : 0,
            'days' => $days
        ];
    }
}
