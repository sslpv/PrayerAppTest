<?php

namespace App\Repository;

use App\Entity\Habit;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Habit>
 */
class HabitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Habit::class);
    }

    /**
     * Trouve ou crée un Habit pour un utilisateur à une date donnée
     */
    public function findOrCreateForUserAndDate(User $user, \DateTimeImmutable $date): Habit
    {
        $habit = $this->findOneBy([
            'user' => $user,
            'date' => $date
        ]);

        if (!$habit) {
            $habit = new Habit();
            $habit->setUser($user);
            $habit->setDate($date);
        }

        return $habit;
    }

    /**
     * Récupère les habitudes récentes pour un utilisateur
     */
    public function findRecentForUser(User $user, int $limit = 7): array
    {
        return $this->createQueryBuilder('h')
            ->andWhere('h.user = :user')
            ->setParameter('user', $user)
            ->orderBy('h.date', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule les statistiques d'habitudes pour un utilisateur
     */
    public function getStatsForUser(User $user, int $days = 30): array
    {
        $startDate = new \DateTimeImmutable("-{$days} days");

        $habits = $this->createQueryBuilder('h')
            ->andWhere('h.user = :user')
            ->andWhere('h.date >= :startDate')
            ->setParameter('user', $user)
            ->setParameter('startDate', $startDate)
            ->getQuery()
            ->getResult();

        $totalPossible = $days * 8; // 8 habitudes par jour
        $totalCompleted = 0;

        foreach ($habits as $habit) {
            $totalCompleted += $habit->getCompletedCount();
        }

        return [
            'total' => $totalPossible,
            'completed' => $totalCompleted,
            'percentage' => $totalPossible > 0 ? ($totalCompleted / $totalPossible) * 100 : 0,
            'days' => $days
        ];
    }
}
