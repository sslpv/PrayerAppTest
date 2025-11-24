<?php

namespace App\Entity;

use App\Repository\QuranProgressRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité QuranProgress - Suivi de la lecture du Coran
 * Enregistre les pages lues et les objectifs quotidiens
 */
#[ORM\Entity(repositoryClass: QuranProgressRepository::class)]
#[ORM\Index(name: 'idx_user_date', columns: ['user_id', 'date'])]
class QuranProgress
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'quranProgress')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $date = null;

    // Nombre de pages lues ce jour
    #[ORM\Column]
    private int $pagesRead = 0;

    // Objectif quotidien de pages
    #[ORM\Column]
    private int $dailyGoal = 2;

    // Numéro de page actuelle (le Coran contient 604 pages)
    #[ORM\Column(nullable: true)]
    private ?int $currentPage = null;

    // Numéro de sourate actuelle (1-114)
    #[ORM\Column(nullable: true)]
    private ?int $currentSurah = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->date = new \DateTimeImmutable('today');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): static
    {
        $this->date = $date;
        return $this;
    }

    public function getPagesRead(): int
    {
        return $this->pagesRead;
    }

    public function setPagesRead(int $pagesRead): static
    {
        $this->pagesRead = max(0, min(604, $pagesRead));
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getDailyGoal(): int
    {
        return $this->dailyGoal;
    }

    public function setDailyGoal(int $dailyGoal): static
    {
        $this->dailyGoal = max(1, $dailyGoal);
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getCurrentPage(): ?int
    {
        return $this->currentPage;
    }

    public function setCurrentPage(?int $currentPage): static
    {
        $this->currentPage = $currentPage;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getCurrentSurah(): ?int
    {
        return $this->currentSurah;
    }

    public function setCurrentSurah(?int $currentSurah): static
    {
        $this->currentSurah = $currentSurah;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    /**
     * Vérifier si l'objectif quotidien est atteint
     */
    public function isGoalAchieved(): bool
    {
        return $this->pagesRead >= $this->dailyGoal;
    }

    /**
     * Calculer le pourcentage de progression
     */
    public function getProgressPercentage(): float
    {
        if ($this->dailyGoal === 0) {
            return 0;
        }
        return min(100, ($this->pagesRead / $this->dailyGoal) * 100);
    }

    /**
     * Calculer le pourcentage de lecture totale du Coran
     */
    public function getTotalProgressPercentage(): float
    {
        if ($this->currentPage === null) {
            return 0;
        }
        return ($this->currentPage / 604) * 100;
    }
}
