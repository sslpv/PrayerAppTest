<?php

namespace App\Controller;

use App\Entity\IslamicEvent;
use App\Repository\IslamicEventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de l'agenda islamique
 * Gère les événements et dates importantes
 */
#[Route('/calendar')]
class CalendarController extends AbstractController
{
    #[Route('/', name: 'app_calendar')]
    public function index(IslamicEventRepository $eventRepository): Response
    {
        // Événements à venir
        $upcomingEvents = $eventRepository->findUpcoming(20);

        // Événements d'aujourd'hui
        $todayEvents = $eventRepository->findToday();

        // Événements du mois en cours
        $now = new \DateTimeImmutable();
        $currentMonthEvents = $eventRepository->findByMonth(
            (int) $now->format('Y'),
            (int) $now->format('m')
        );

        return $this->render('calendar/index.html.twig', [
            'upcomingEvents' => $upcomingEvents,
            'todayEvents' => $todayEvents,
            'currentMonthEvents' => $currentMonthEvents,
            'currentMonth' => $now,
        ]);
    }

    #[Route('/month/{year}/{month}', name: 'app_calendar_month')]
    public function month(
        int $year,
        int $month,
        IslamicEventRepository $eventRepository
    ): Response {
        if ($month < 1 || $month > 12) {
            $this->addFlash('error', 'Mois invalide');
            return $this->redirectToRoute('app_calendar');
        }

        $events = $eventRepository->findByMonth($year, $month);
        $selectedMonth = new \DateTimeImmutable("$year-$month-01");

        return $this->render('calendar/month.html.twig', [
            'events' => $events,
            'selectedMonth' => $selectedMonth,
        ]);
    }

    #[Route('/event/{id}', name: 'app_calendar_event')]
    public function event(IslamicEvent $event): Response
    {
        return $this->render('calendar/event.html.twig', [
            'event' => $event,
        ]);
    }

    /**
     * Route d'initialisation pour créer des événements de base
     * À supprimer en production ou protéger avec une authentification admin
     */
    #[Route('/initialize-events', name: 'app_calendar_initialize')]
    public function initializeEvents(EntityManagerInterface $entityManager): Response
    {
        // Vérifier s'il y a déjà des événements
        $existingEvents = $entityManager->getRepository(IslamicEvent::class)->findAll();
        if (count($existingEvents) > 0) {
            $this->addFlash('warning', 'Des événements existent déjà');
            return $this->redirectToRoute('app_calendar');
        }

        // Créer des événements de base pour l'année en cours
        $events = [
            [
                'title' => 'Jumua (Vendredi)',
                'description' => 'Prière du vendredi - jour sacré de la semaine',
                'date' => new \DateTimeImmutable('next friday'),
                'type' => 'friday',
                'recurring' => true,
            ],
            [
                'title' => 'Laylat al-Qadr',
                'description' => 'La Nuit du Destin - Une des nuits les plus sacrées',
                'date' => new \DateTimeImmutable('+3 months'),
                'hijri' => '27 Ramadan',
                'type' => 'ramadan',
                'recurring' => true,
            ],
            [
                'title' => 'Aid al-Fitr',
                'description' => 'Fête de la rupture du jeûne',
                'date' => new \DateTimeImmutable('+4 months'),
                'hijri' => '1 Shawwal',
                'type' => 'eid',
                'recurring' => true,
            ],
            [
                'title' => 'Aid al-Adha',
                'description' => 'Fête du sacrifice',
                'date' => new \DateTimeImmutable('+6 months'),
                'hijri' => '10 Dhul Hijjah',
                'type' => 'eid',
                'recurring' => true,
            ],
        ];

        foreach ($events as $eventData) {
            $event = new IslamicEvent();
            $event->setTitle($eventData['title']);
            $event->setDescription($eventData['description']);
            $event->setEventDate($eventData['date']);
            $event->setEventType($eventData['type']);
            $event->setIsRecurring($eventData['recurring']);

            if (isset($eventData['hijri'])) {
                $event->setHijriDate($eventData['hijri']);
            }

            $entityManager->persist($event);
        }

        $entityManager->flush();

        $this->addFlash('success', 'Événements initialisés avec succès');
        return $this->redirectToRoute('app_calendar');
    }
}
