<?php

namespace App\Repository;

use App\Entity\MissedPrayer;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MissedPrayer>
 */
class MissedPrayerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MissedPrayer::class);
    }

    /**
     * Trouve ou crée un MissedPrayer pour un utilisateur et un type de prière
     */
    public function findOrCreateForUserAndPrayer(User $user, string $prayerName): MissedPrayer
    {
        $missedPrayer = $this->findOneBy([
            'user' => $user,
            'prayerName' => strtolower($prayerName)
        ]);

        if (!$missedPrayer) {
            $missedPrayer = new MissedPrayer();
            $missedPrayer->setUser($user);
            $missedPrayer->setPrayerName($prayerName);
        }

        return $missedPrayer;
    }

    /**
     * Récupère tous les compteurs de prières ratées pour un utilisateur
     */
    public function findAllForUser(User $user): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.user = :user')
            ->setParameter('user', $user)
            ->orderBy('m.prayerName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule le total de prières ratées pour un utilisateur
     */
    public function getTotalMissedForUser(User $user): int
    {
        $result = $this->createQueryBuilder('m')
            ->select('SUM(m.count) as total')
            ->andWhere('m.user = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) ($result ?? 0);
    }

    /**
     * Initialise les compteurs pour un nouvel utilisateur
     */
    public function initializeForUser(User $user): void
    {
        $prayers = ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'];
        $em = $this->getEntityManager();

        foreach ($prayers as $prayerName) {
            $existing = $this->findOneBy([
                'user' => $user,
                'prayerName' => $prayerName
            ]);

            if (!$existing) {
                $missedPrayer = new MissedPrayer();
                $missedPrayer->setUser($user);
                $missedPrayer->setPrayerName($prayerName);
                $missedPrayer->setCount(0);
                $em->persist($missedPrayer);
            }
        }

        $em->flush();
    }
}
