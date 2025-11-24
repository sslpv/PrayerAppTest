<?php

namespace App\Entity;

use App\Repository\DhikrRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité Dhikr - Compteur de Dhikr (invocations)
 * Permet de compter les différentes invocations quotidiennes
 */
#[ORM\Entity(repositoryClass: DhikrRepository::class)]
#[ORM\Index(name: 'idx_user_date', columns: ['user_id', 'date'])]
class Dhikr
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'dhikrs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $date = null;

    // Type de dhikr
    #[ORM\Column(length: 100)]
    private ?string $dhikrType = null;

    // Texte du dhikr en arabe
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $arabicText = null;

    // Traduction
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $translation = null;

    // Compteur
    #[ORM\Column]
    private int $count = 0;

    // Objectif quotidien
    #[ORM\Column]
    private int $dailyGoal = 33;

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

    public function getDhikrType(): ?string
    {
        return $this->dhikrType;
    }

    public function setDhikrType(string $dhikrType): static
    {
        $this->dhikrType = $dhikrType;
        return $this;
    }

    public function getArabicText(): ?string
    {
        return $this->arabicText;
    }

    public function setArabicText(?string $arabicText): static
    {
        $this->arabicText = $arabicText;
        return $this;
    }

    public function getTranslation(): ?string
    {
        return $this->translation;
    }

    public function setTranslation(?string $translation): static
    {
        $this->translation = $translation;
        return $this;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function setCount(int $count): static
    {
        $this->count = max(0, $count);
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function increment(int $amount = 1): static
    {
        $this->count += $amount;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function reset(): static
    {
        $this->count = 0;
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
     * Vérifier si l'objectif est atteint
     */
    public function isGoalAchieved(): bool
    {
        return $this->count >= $this->dailyGoal;
    }

    /**
     * Calculer le pourcentage de progression
     */
    public function getProgressPercentage(): float
    {
        if ($this->dailyGoal === 0) {
            return 0;
        }
        return min(100, ($this->count / $this->dailyGoal) * 100);
    }
}
