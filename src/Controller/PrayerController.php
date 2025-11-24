<?php

namespace App\Controller;

use App\Repository\MissedPrayerRepository;
use App\Repository\PrayerDayRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de gestion des prières quotidiennes
 * Permet de suivre et marquer les prières accomplies
 */
#[Route('/prayer')]
class PrayerController extends AbstractController
{
    #[Route('/', name: 'app_prayer')]
    public function index(PrayerDayRepository $prayerDayRepository): Response
    {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        // Récupérer les prières d'aujourd'hui
        $todayPrayer = $prayerDayRepository->findOrCreateForUserAndDate($user, $today);

        // Récupérer l'historique récent
        $recentPrayers = $prayerDayRepository->findRecentForUser($user, 30);

        // Statistiques
        $stats = $prayerDayRepository->getStatsForUser($user, 30);

        return $this->render('prayer/index.html.twig', [
            'todayPrayer' => $todayPrayer,
            'recentPrayers' => $recentPrayers,
            'stats' => $stats,
        ]);
    }

    #[Route('/toggle/{prayerName}', name: 'app_prayer_toggle', methods: ['POST'])]
    public function togglePrayer(
        string $prayerName,
        Request $request,
        PrayerDayRepository $prayerDayRepository,
        MissedPrayerRepository $missedPrayerRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        // Récupérer ou créer le PrayerDay
        $prayerDay = $prayerDayRepository->findOrCreateForUserAndDate($user, $today);

        // Mapper les noms de prières aux méthodes
        $prayerMethods = [
            'fajr' => ['is' => 'isFajrDone', 'set' => 'setFajrDone'],
            'dhuhr' => ['is' => 'isDhuhrDone', 'set' => 'setDhuhrDone'],
            'asr' => ['is' => 'isAsrDone', 'set' => 'setAsrDone'],
            'maghrib' => ['is' => 'isMaghribDone', 'set' => 'setMaghribDone'],
            'isha' => ['is' => 'isIshaDone', 'set' => 'setIshaDone'],
        ];

        if (!isset($prayerMethods[$prayerName])) {
            return new JsonResponse(['error' => 'Prière invalide'], 400);
        }

        // Toggle l'état de la prière
        $isMethod = $prayerMethods[$prayerName]['is'];
        $setMethod = $prayerMethods[$prayerName]['set'];
        $currentState = $prayerDay->$isMethod();
        $newState = !$currentState;
        $prayerDay->$setMethod($newState);

        // Si la prière passe de "non faite" à "faite", on peut retirer du compteur de rattrapage
        // Si elle passe de "faite" à "non faite", on l'ajoute au compteur
        if (!$newState) {
            // Prière marquée comme non faite -> ajouter au compteur de rattrapage
            $missedPrayer = $missedPrayerRepository->findOrCreateForUserAndPrayer($user, $prayerName);
            $missedPrayer->addMissed(1);
            $entityManager->persist($missedPrayer);
        }

        $entityManager->persist($prayerDay);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'prayerName' => $prayerName,
            'newState' => $newState,
            'completedCount' => $prayerDay->getCompletedCount(),
            'percentage' => $prayerDay->getCompletionPercentage(),
        ]);
    }

    #[Route('/history/{date}', name: 'app_prayer_history')]
    public function history(
        string $date,
        PrayerDayRepository $prayerDayRepository
    ): Response {
        $user = $this->getUser();

        try {
            $selectedDate = new \DateTimeImmutable($date);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Date invalide');
            return $this->redirectToRoute('app_prayer');
        }

        $prayerDay = $prayerDayRepository->findOrCreateForUserAndDate($user, $selectedDate);

        return $this->render('prayer/history.html.twig', [
            'prayerDay' => $prayerDay,
            'date' => $selectedDate,
        ]);
    }
}
