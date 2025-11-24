<?php

namespace App\Controller;

use App\Repository\DhikrRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de gestion des Dhikr (invocations)
 * Permet de compter et suivre les invocations quotidiennes
 */
#[Route('/dhikr')]
class DhikrController extends AbstractController
{
    // Dhikr prédéfinis avec leurs textes
    private const DHIKR_TYPES = [
        'subhanallah' => [
            'name' => 'Subhan Allah',
            'arabic' => 'سُبْحَانَ اللَّهِ',
            'translation' => 'Gloire à Allah',
            'goal' => 33
        ],
        'alhamdulillah' => [
            'name' => 'Alhamdulillah',
            'arabic' => 'الْحَمْدُ لِلَّهِ',
            'translation' => 'Louange à Allah',
            'goal' => 33
        ],
        'allahuakbar' => [
            'name' => 'Allahu Akbar',
            'arabic' => 'اللَّهُ أَكْبَرُ',
            'translation' => 'Allah est le Plus Grand',
            'goal' => 34
        ],
        'laилаха' => [
            'name' => 'La ilaha illa Allah',
            'arabic' => 'لَا إِلَٰهَ إِلَّا ٱللَّٰهُ',
            'translation' => 'Il n\'y a de divinité qu\'Allah',
            'goal' => 100
        ],
        'astaghfirullah' => [
            'name' => 'Astaghfirullah',
            'arabic' => 'أَسْتَغْفِرُ اللَّهَ',
            'translation' => 'Je demande pardon à Allah',
            'goal' => 100
        ],
        'salawat' => [
            'name' => 'Salawat sur le Prophète',
            'arabic' => 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّدٍ',
            'translation' => 'Ô Allah, prie sur Muhammad',
            'goal' => 10
        ],
    ];

    #[Route('/', name: 'app_dhikr')]
    public function index(DhikrRepository $dhikrRepository): Response
    {
        $user = $this->getUser();

        // Dhikrs d'aujourd'hui
        $todayDhikrs = $dhikrRepository->findTodayForUser($user);

        // Total de dhikrs ce mois
        $totalThisMonth = $dhikrRepository->getTotalCountForUser($user, 30);

        // Créer un tableau avec tous les types de dhikr
        $dhikrData = [];
        foreach (self::DHIKR_TYPES as $key => $dhikrInfo) {
            $dhikr = null;
            foreach ($todayDhikrs as $td) {
                if ($td->getDhikrType() === $key) {
                    $dhikr = $td;
                    break;
                }
            }
            $dhikrData[$key] = [
                'info' => $dhikrInfo,
                'dhikr' => $dhikr,
            ];
        }

        return $this->render('dhikr/index.html.twig', [
            'dhikrData' => $dhikrData,
            'totalThisMonth' => $totalThisMonth,
        ]);
    }

    #[Route('/increment/{dhikrType}', name: 'app_dhikr_increment', methods: ['POST'])]
    public function increment(
        string $dhikrType,
        Request $request,
        DhikrRepository $dhikrRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        if (!isset(self::DHIKR_TYPES[$dhikrType])) {
            return new JsonResponse(['error' => 'Type de dhikr invalide'], 400);
        }

        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $dhikr = $dhikrRepository->findOrCreateForUserTypeAndDate($user, $dhikrType, $today);

        // S'il s'agit d'un nouveau dhikr, initialiser avec les informations prédéfinies
        if (!$dhikr->getId()) {
            $dhikrInfo = self::DHIKR_TYPES[$dhikrType];
            $dhikr->setArabicText($dhikrInfo['arabic']);
            $dhikr->setTranslation($dhikrInfo['translation']);
            $dhikr->setDailyGoal($dhikrInfo['goal']);
        }

        // Incrémenter
        $amount = (int) $request->request->get('amount', 1);
        $dhikr->increment($amount);

        $entityManager->persist($dhikr);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'dhikrType' => $dhikrType,
            'newCount' => $dhikr->getCount(),
            'dailyGoal' => $dhikr->getDailyGoal(),
            'isGoalAchieved' => $dhikr->isGoalAchieved(),
            'progressPercentage' => $dhikr->getProgressPercentage(),
        ]);
    }

    #[Route('/reset/{dhikrType}', name: 'app_dhikr_reset', methods: ['POST'])]
    public function reset(
        string $dhikrType,
        DhikrRepository $dhikrRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $dhikr = $dhikrRepository->findOrCreateForUserTypeAndDate($user, $dhikrType, $today);
        $dhikr->reset();

        $entityManager->persist($dhikr);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'dhikrType' => $dhikrType,
            'newCount' => 0,
        ]);
    }

    #[Route('/set-goal/{dhikrType}', name: 'app_dhikr_set_goal', methods: ['POST'])]
    public function setGoal(
        string $dhikrType,
        Request $request,
        DhikrRepository $dhikrRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $user = $this->getUser();
        $today = new \DateTimeImmutable('today');

        $dhikr = $dhikrRepository->findOrCreateForUserTypeAndDate($user, $dhikrType, $today);
        $goal = (int) $request->request->get('goal', 33);
        $dhikr->setDailyGoal($goal);

        $entityManager->persist($dhikr);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'dhikrType' => $dhikrType,
            'newGoal' => $dhikr->getDailyGoal(),
            'progressPercentage' => $dhikr->getProgressPercentage(),
        ]);
    }
}
