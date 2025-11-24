<?php

namespace App\Controller;

use App\Repository\HabitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de gestion des bonnes habitudes
 * Permet de suivre les pratiques spirituelles quotidiennes
 */
#[Route('/habit')]
class HabitController extends AbstractController
{
    #[Route('/', name: 'app_habit')]
    public function index(HabitRepository $habitRepository): Response
    {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        // Habitudes d'aujourd'hui
        $todayHabit = $habitRepository->findOrCreateForUserAndDate($user, $today);

        // Historique récent
        $recentHabits = $habitRepository->findRecentForUser($user, 30);

        // Statistiques
        $stats = $habitRepository->getStatsForUser($user, 30);

        return $this->render('habit/index.html.twig', [
            'todayHabit' => $todayHabit,
            'recentHabits' => $recentHabits,
            'stats' => $stats,
        ]);
    }

    #[Route('/toggle/{habitName}', name: 'app_habit_toggle', methods: ['POST'])]
    public function toggleHabit(
        string $habitName,
        HabitRepository $habitRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $habit = $habitRepository->findOrCreateForUserAndDate($user, $today);

        // Mapper les noms d'habitudes aux méthodes
        $habitMethods = [
            'prayerOnTime' => ['is' => 'isPrayerOnTime', 'set' => 'setPrayerOnTime'],
            'quranReading' => ['is' => 'isQuranReading', 'set' => 'setQuranReading'],
            'charity' => ['is' => 'isCharity', 'set' => 'setCharity'],
            'goodDeed' => ['is' => 'isGoodDeed', 'set' => 'setGoodDeed'],
            'dhikrAfterPrayer' => ['is' => 'isDhikrAfterPrayer', 'set' => 'setDhikrAfterPrayer'],
            'nightPrayer' => ['is' => 'isNightPrayer', 'set' => 'setNightPrayer'],
            'duhaaPrayer' => ['is' => 'isDuhaaPrayer', 'set' => 'setDuhaaPrayer'],
            'sunnahFasting' => ['is' => 'isSunnahFasting', 'set' => 'setSunnahFasting'],
        ];

        if (!isset($habitMethods[$habitName])) {
            return new JsonResponse(['error' => 'Habitude invalide'], 400);
        }

        // Toggle l'état de l'habitude
        $isMethod = $habitMethods[$habitName]['is'];
        $setMethod = $habitMethods[$habitName]['set'];
        $currentState = $habit->$isMethod();
        $newState = !$currentState;
        $habit->$setMethod($newState);

        $entityManager->persist($habit);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'habitName' => $habitName,
            'newState' => $newState,
            'completedCount' => $habit->getCompletedCount(),
            'percentage' => $habit->getCompletionPercentage(),
        ]);
    }

    #[Route('/notes', name: 'app_habit_notes', methods: ['POST'])]
    public function updateNotes(
        Request $request,
        HabitRepository $habitRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $habit = $habitRepository->findOrCreateForUserAndDate($user, $today);
        $habit->setNotes($request->request->get('notes'));

        $entityManager->persist($habit);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'notes' => $habit->getNotes(),
        ]);
    }
}
