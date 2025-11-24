<?php

namespace App\Entity;

use App\Repository\MissedPrayerRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité MissedPrayer - Compteur de prières ratées à rattraper
 * Gère le nombre de prières en attente de rattrapage (Qada)
 */
#[ORM\Entity(repositoryClass: MissedPrayerRepository::class)]
#[ORM\Index(name: 'idx_user_prayer', columns: ['user_id', 'prayer_name'])]
class MissedPrayer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'missedPrayers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    // Nom de la prière (fajr, dhuhr, asr, maghrib, isha)
    #[ORM\Column(length: 20)]
    private ?string $prayerName = null;

    // Nombre de prières à rattraper
    #[ORM\Column]
    private int $count = 0;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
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

    public function getPrayerName(): ?string
    {
        return $this->prayerName;
    }

    public function setPrayerName(string $prayerName): static
    {
        $this->prayerName = strtolower($prayerName);
        return $this;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function setCount(int $count): static
    {
        $this->count = max(0, $count); // Ne peut pas être négatif
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    /**
     * Ajouter des prières ratées
     */
    public function addMissed(int $amount = 1): static
    {
        $this->count += $amount;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    /**
     * Marquer des prières comme rattrapées
     */
    public function addCompleted(int $amount = 1): static
    {
        $this->count = max(0, $this->count - $amount);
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
     * Formater le nom de la prière pour l'affichage
     */
    public function getDisplayName(): string
    {
        return ucfirst($this->prayerName);
    }
}
