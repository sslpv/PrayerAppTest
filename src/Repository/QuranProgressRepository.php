<?php

namespace App\Repository;

use App\Entity\QuranProgress;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<QuranProgress>
 */
class QuranProgressRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, QuranProgress::class);
    }

    /**
     * Trouve ou crée un QuranProgress pour un utilisateur à une date donnée
     */
    public function findOrCreateForUserAndDate(User $user, \DateTimeImmutable $date): QuranProgress
    {
        $progress = $this->findOneBy([
            'user' => $user,
            'date' => $date
        ]);

        if (!$progress) {
            $progress = new QuranProgress();
            $progress->setUser($user);
            $progress->setDate($date);
        }

        return $progress;
    }

    /**
     * Récupère les progrès récents pour un utilisateur
     */
    public function findRecentForUser(User $user, int $limit = 7): array
    {
        return $this->createQueryBuilder('q')
            ->andWhere('q.user = :user')
            ->setParameter('user', $user)
            ->orderBy('q.date', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule le total de pages lues sur une période
     */
    public function getTotalPagesReadForUser(User $user, int $days = 30): int
    {
        $startDate = new \DateTimeImmutable("-{$days} days");

        $result = $this->createQueryBuilder('q')
            ->select('SUM(q.pagesRead) as total')
            ->andWhere('q.user = :user')
            ->andWhere('q.date >= :startDate')
            ->setParameter('user', $user)
            ->setParameter('startDate', $startDate)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) ($result ?? 0);
    }

    /**
     * Récupère la position actuelle dans le Coran
     */
    public function getCurrentPositionForUser(User $user): ?QuranProgress
    {
        return $this->createQueryBuilder('q')
            ->andWhere('q.user = :user')
            ->andWhere('q.currentPage IS NOT NULL')
            ->setParameter('user', $user)
            ->orderBy('q.date', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
