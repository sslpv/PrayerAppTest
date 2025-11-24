<?php

namespace App\Entity;

use App\Repository\PrayerDayRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité PrayerDay - Suivi quotidien des prières
 * Enregistre l'état de chaque prière pour une journée donnée
 */
#[ORM\Entity(repositoryClass: PrayerDayRepository::class)]
#[ORM\Index(name: 'idx_user_date', columns: ['user_id', 'date'])]
class PrayerDay
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'prayerDays')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $date = null;

    // Statut des 5 prières quotidiennes
    #[ORM\Column(type: 'boolean')]
    private bool $fajrDone = false;

    #[ORM\Column(type: 'boolean')]
    private bool $dhuhrDone = false;

    #[ORM\Column(type: 'boolean')]
    private bool $asrDone = false;

    #[ORM\Column(type: 'boolean')]
    private bool $maghribDone = false;

    #[ORM\Column(type: 'boolean')]
    private bool $ishaDone = false;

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

    public function isFajrDone(): bool
    {
        return $this->fajrDone;
    }

    public function setFajrDone(bool $fajrDone): static
    {
        $this->fajrDone = $fajrDone;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isDhuhrDone(): bool
    {
        return $this->dhuhrDone;
    }

    public function setDhuhrDone(bool $dhuhrDone): static
    {
        $this->dhuhrDone = $dhuhrDone;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isAsrDone(): bool
    {
        return $this->asrDone;
    }

    public function setAsrDone(bool $asrDone): static
    {
        $this->asrDone = $asrDone;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isMaghribDone(): bool
    {
        return $this->maghribDone;
    }

    public function setMaghribDone(bool $maghribDone): static
    {
        $this->maghribDone = $maghribDone;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function isIshaDone(): bool
    {
        return $this->ishaDone;
    }

    public function setIshaDone(bool $ishaDone): static
    {
        $this->ishaDone = $ishaDone;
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
     * Retourne le nombre de prières accomplies ce jour
     */
    public function getCompletedCount(): int
    {
        $count = 0;
        if ($this->fajrDone) $count++;
        if ($this->dhuhrDone) $count++;
        if ($this->asrDone) $count++;
        if ($this->maghribDone) $count++;
        if ($this->ishaDone) $count++;
        return $count;
    }

    /**
     * Vérifie si toutes les prières sont accomplies
     */
    public function isComplete(): bool
    {
        return $this->getCompletedCount() === 5;
    }

    /**
     * Retourne le pourcentage de prières accomplies
     */
    public function getCompletionPercentage(): float
    {
        return ($this->getCompletedCount() / 5) * 100;
    }
}
