<?php

namespace App\Controller;

use App\Repository\QuranProgressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de suivi de la lecture du Coran
 * Gère le progrès de lecture et les objectifs
 */
#[Route('/quran')]
class QuranController extends AbstractController
{
    #[Route('/', name: 'app_quran')]
    public function index(QuranProgressRepository $quranProgressRepository): Response
    {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        // Progrès d'aujourd'hui
        $todayProgress = $quranProgressRepository->findOrCreateForUserAndDate($user, $today);

        // Position actuelle
        $currentPosition = $quranProgressRepository->getCurrentPositionForUser($user);

        // Historique récent
        $recentProgress = $quranProgressRepository->findRecentForUser($user, 30);

        // Total de pages lues ce mois
        $totalPagesThisMonth = $quranProgressRepository->getTotalPagesReadForUser($user, 30);

        return $this->render('quran/index.html.twig', [
            'todayProgress' => $todayProgress,
            'currentPosition' => $currentPosition,
            'recentProgress' => $recentProgress,
            'totalPagesThisMonth' => $totalPagesThisMonth,
        ]);
    }

    #[Route('/update', name: 'app_quran_update', methods: ['POST'])]
    public function updateProgress(
        Request $request,
        QuranProgressRepository $quranProgressRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $progress = $quranProgressRepository->findOrCreateForUserAndDate($user, $today);

        // Mettre à jour les valeurs
        if ($request->request->has('pagesRead')) {
            $progress->setPagesRead((int) $request->request->get('pagesRead'));
        }

        if ($request->request->has('currentPage')) {
            $progress->setCurrentPage((int) $request->request->get('currentPage'));
        }

        if ($request->request->has('currentSurah')) {
            $progress->setCurrentSurah((int) $request->request->get('currentSurah'));
        }

        if ($request->request->has('dailyGoal')) {
            $progress->setDailyGoal((int) $request->request->get('dailyGoal'));
        }

        if ($request->request->has('notes')) {
            $progress->setNotes($request->request->get('notes'));
        }

        $entityManager->persist($progress);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'pagesRead' => $progress->getPagesRead(),
            'currentPage' => $progress->getCurrentPage(),
            'isGoalAchieved' => $progress->isGoalAchieved(),
            'progressPercentage' => $progress->getProgressPercentage(),
            'totalProgressPercentage' => $progress->getTotalProgressPercentage(),
        ]);
    }

    #[Route('/add-pages', name: 'app_quran_add_pages', methods: ['POST'])]
    public function addPages(
        Request $request,
        QuranProgressRepository $quranProgressRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $progress = $quranProgressRepository->findOrCreateForUserAndDate($user, $today);

        // Ajouter des pages
        $pagesToAdd = (int) $request->request->get('pages', 1);
        $currentPages = $progress->getPagesRead();
        $progress->setPagesRead($currentPages + $pagesToAdd);

        // Mettre à jour la page actuelle si fournie
        if ($currentPosition = $progress->getCurrentPage()) {
            $newPage = min(604, $currentPosition + $pagesToAdd);
            $progress->setCurrentPage($newPage);
        }

        $entityManager->persist($progress);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'pagesRead' => $progress->getPagesRead(),
            'currentPage' => $progress->getCurrentPage(),
            'isGoalAchieved' => $progress->isGoalAchieved(),
            'progressPercentage' => $progress->getProgressPercentage(),
        ]);
    }
}
