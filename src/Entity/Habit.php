<?php

namespace App\Entity;

use App\Repository\HabitRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité Habit - Suivi des bonnes habitudes spirituelles
 * Permet de suivre différentes pratiques quotidiennes
 */
#[ORM\Entity(repositoryClass: HabitRepository::class)]
#[ORM\Index(name: 'idx_user_date', columns: ['user_id', 'date'])]
class Habit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'habits')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $date = null;

    // Différentes bonnes habitudes à suivre
    #[ORM\Column(type: 'boolean')]
    private bool $prayerOnTime = false;

    #[ORM\Column(type: 'boolean')]
    private bool $quranReading = false;

    #[ORM\Column(type: 'boolean')]
    private bool $charity = false;

    #[ORM\Column(type: 'boolean')]
    private bool $goodDeed = false;

    #[ORM\Column(type: 'boolean')]
    private bool $dhikrAfterPrayer = false;

    #[ORM\Column(type: 'boolean')]
    private bool $nightPrayer = false;

    #[ORM\Column(type: 'boolean')]
    private bool $duhaaPrayer = false;

    #[ORM\Column(type: 'boolean')]
    private bool $sunnahFasting = false;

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

    public function isPrayerOnTime(): bool
    {
        return $this->prayerOnTime;
    }

    public function setPrayerOnTime(bool $prayerOnTime): static
    {
        $this->prayerOnTime = $prayerOnTime;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isQuranReading(): bool
    {
        return $this->quranReading;
    }

    public function setQuranReading(bool $quranReading): static
    {
        $this->quranReading = $quranReading;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isCharity(): bool
    {
        return $this->charity;
    }

    public function setCharity(bool $charity): static
    {
        $this->charity = $charity;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isGoodDeed(): bool
    {
        return $this->goodDeed;
    }

    public function setGoodDeed(bool $goodDeed): static
    {
        $this->goodDeed = $goodDeed;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isDhikrAfterPrayer(): bool
    {
        return $this->dhikrAfterPrayer;
    }

    public function setDhikrAfterPrayer(bool $dhikrAfterPrayer): static
    {
        $this->dhikrAfterPrayer = $dhikrAfterPrayer;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isNightPrayer(): bool
    {
        return $this->nightPrayer;
    }

    public function setNightPrayer(bool $nightPrayer): static
    {
        $this->nightPrayer = $nightPrayer;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isDuhaaPrayer(): bool
    {
        return $this->duhaaPrayer;
    }

    public function setDuhaaPrayer(bool $duhaaPrayer): static
    {
        $this->duhaaPrayer = $duhaaPrayer;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isSunnahFasting(): bool
    {
        return $this->sunnahFasting;
    }

    public function setSunnahFasting(bool $sunnahFasting): static
    {
        $this->sunnahFasting = $sunnahFasting;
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
     * Compter le nombre d'habitudes accomplies
     */
    public function getCompletedCount(): int
    {
        $count = 0;
        if ($this->prayerOnTime) $count++;
        if ($this->quranReading) $count++;
        if ($this->charity) $count++;
        if ($this->goodDeed) $count++;
        if ($this->dhikrAfterPrayer) $count++;
        if ($this->nightPrayer) $count++;
        if ($this->duhaaPrayer) $count++;
        if ($this->sunnahFasting) $count++;
        return $count;
    }

    /**
     * Calculer le pourcentage de réussite
     */
    public function getCompletionPercentage(): float
    {
        return ($this->getCompletedCount() / 8) * 100;
    }
}
