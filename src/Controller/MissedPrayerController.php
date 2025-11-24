<?php

namespace App\Controller;

use App\Repository\MissedPrayerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de gestion des prières ratées (Qada)
 * Permet de gérer le compteur de prières à rattraper
 */
#[Route('/missed-prayer')]
class MissedPrayerController extends AbstractController
{
    #[Route('/', name: 'app_missed_prayer')]
    public function index(MissedPrayerRepository $missedPrayerRepository): Response
    {
        $user = $this->getUser();

        // Récupérer tous les compteurs de prières ratées
        $missedPrayers = $missedPrayerRepository->findAllForUser($user);

        // Calculer le total
        $totalMissed = $missedPrayerRepository->getTotalMissedForUser($user);

        return $this->render('missed_prayer/index.html.twig', [
            'missedPrayers' => $missedPrayers,
            'totalMissed' => $totalMissed,
        ]);
    }

    #[Route('/add/{prayerName}', name: 'app_missed_prayer_add', methods: ['POST'])]
    public function addMissed(
        string $prayerName,
        Request $request,
        MissedPrayerRepository $missedPrayerRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();

        // Récupérer ou créer le compteur
        $missedPrayer = $missedPrayerRepository->findOrCreateForUserAndPrayer($user, $prayerName);

        // Ajouter une prière ratée
        $amount = $request->request->get('amount', 1);
        $missedPrayer->addMissed((int) $amount);

        $entityManager->persist($missedPrayer);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'prayerName' => $prayerName,
            'newCount' => $missedPrayer->getCount(),
            'totalMissed' => $missedPrayerRepository->getTotalMissedForUser($user),
        ]);
    }

    #[Route('/complete/{prayerName}', name: 'app_missed_prayer_complete', methods: ['POST'])]
    public function completeMissed(
        string $prayerName,
        Request $request,
        MissedPrayerRepository $missedPrayerRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();

        // Récupérer le compteur
        $missedPrayer = $missedPrayerRepository->findOrCreateForUserAndPrayer($user, $prayerName);

        // Marquer une prière comme rattrapée
        $amount = $request->request->get('amount', 1);
        $missedPrayer->addCompleted((int) $amount);

        $entityManager->persist($missedPrayer);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'prayerName' => $prayerName,
            'newCount' => $missedPrayer->getCount(),
            'totalMissed' => $missedPrayerRepository->getTotalMissedForUser($user),
        ]);
    }

    #[Route('/set/{prayerName}', name: 'app_missed_prayer_set', methods: ['POST'])]
    public function setCount(
        string $prayerName,
        Request $request,
        MissedPrayerRepository $missedPrayerRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();

        // Récupérer le compteur
        $missedPrayer = $missedPrayerRepository->findOrCreateForUserAndPrayer($user, $prayerName);

        // Définir directement le compte
        $count = $request->request->get('count', 0);
        $missedPrayer->setCount((int) $count);

        $entityManager->persist($missedPrayer);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'prayerName' => $prayerName,
            'newCount' => $missedPrayer->getCount(),
            'totalMissed' => $missedPrayerRepository->getTotalMissedForUser($user),
        ]);
    }
}
