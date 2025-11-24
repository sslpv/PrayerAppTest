<?php

namespace App\Controller;

use App\Repository\HabitRepository;
use App\Repository\IslamicEventRepository;
use App\Repository\MissedPrayerRepository;
use App\Repository\PrayerDayRepository;
use App\Repository\QuranProgressRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur du tableau de bord principal
 * Affiche une vue d'ensemble de toutes les activités spirituelles
 */
class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        PrayerDayRepository $prayerDayRepository,
        MissedPrayerRepository $missedPrayerRepository,
        QuranProgressRepository $quranProgressRepository,
        HabitRepository $habitRepository,
        IslamicEventRepository $islamicEventRepository
    ): Response {
        $user = $this->getUser();

        // Récupérer les données pour le tableau de bord
        $today = new \DateTimeImmutable('today');

        // Prière d'aujourd'hui
        $todayPrayer = $prayerDayRepository->findOrCreateForUserAndDate($user, $today);

        // Prières ratées
        $missedPrayers = $missedPrayerRepository->findAllForUser($user);
        $totalMissed = $missedPrayerRepository->getTotalMissedForUser($user);

        // Statistiques des 30 derniers jours
        $prayerStats = $prayerDayRepository->getStatsForUser($user, 30);
        $recentPrayers = $prayerDayRepository->findRecentForUser($user, 7);

        // Progrès du Coran
        $currentQuranPosition = $quranProgressRepository->getCurrentPositionForUser($user);
        $totalPagesRead = $quranProgressRepository->getTotalPagesReadForUser($user, 30);

        // Habitudes
        $todayHabit = $habitRepository->findOrCreateForUserAndDate($user, $today);
        $habitStats = $habitRepository->getStatsForUser($user, 30);

        // Événements à venir
        $upcomingEvents = $islamicEventRepository->findUpcoming(5);
        $todayEvents = $islamicEventRepository->findToday();

        return $this->render('dashboard/index.html.twig', [
            'todayPrayer' => $todayPrayer,
            'missedPrayers' => $missedPrayers,
            'totalMissed' => $totalMissed,
            'prayerStats' => $prayerStats,
            'recentPrayers' => $recentPrayers,
            'currentQuranPosition' => $currentQuranPosition,
            'totalPagesRead' => $totalPagesRead,
            'todayHabit' => $todayHabit,
            'habitStats' => $habitStats,
            'upcomingEvents' => $upcomingEvents,
            'todayEvents' => $todayEvents,
        ]);
    }

    #[Route('/change-locale/{locale}', name: 'app_change_locale', methods: ['POST'])]
    public function changeLocale(string $locale, Request $request): Response
    {
        // Vérifier que la locale est valide
        if (!in_array($locale, ['fr', 'tr'])) {
            $locale = 'fr';
        }

        // Stocker la locale dans la session
        $request->getSession()->set('_locale', $locale);
        $request->setLocale($locale);

        return new Response('', Response::HTTP_OK);
    }
}
