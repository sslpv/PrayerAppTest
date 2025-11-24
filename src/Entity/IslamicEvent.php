<?php

namespace App\Entity;

use App\Repository\IslamicEventRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité IslamicEvent - Agenda islamique
 * Gère les dates importantes et événements religieux
 */
#[ORM\Entity(repositoryClass: IslamicEventRepository::class)]
#[ORM\Index(name: 'idx_date', columns: ['event_date'])]
class IslamicEvent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $eventDate = null;

    // Date hijri (hégirien) - Format: "15 Ramadan 1446"
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $hijriDate = null;

    // Type d'événement
    #[ORM\Column(length: 50)]
    private ?string $eventType = null; // ramadan, eid, friday, special

    // Est-ce un événement récurrent chaque année
    #[ORM\Column(type: 'boolean')]
    private bool $isRecurring = false;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getEventDate(): ?\DateTimeImmutable
    {
        return $this->eventDate;
    }

    public function setEventDate(\DateTimeImmutable $eventDate): static
    {
        $this->eventDate = $eventDate;
        return $this;
    }

    public function getHijriDate(): ?string
    {
        return $this->hijriDate;
    }

    public function setHijriDate(?string $hijriDate): static
    {
        $this->hijriDate = $hijriDate;
        return $this;
    }

    public function getEventType(): ?string
    {
        return $this->eventType;
    }

    public function setEventType(string $eventType): static
    {
        $this->eventType = $eventType;
        return $this;
    }

    public function isRecurring(): bool
    {
        return $this->isRecurring;
    }

    public function setIsRecurring(bool $isRecurring): static
    {
        $this->isRecurring = $isRecurring;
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

    /**
     * Vérifier si l'événement est passé
     */
    public function isPast(): bool
    {
        $now = new \DateTimeImmutable('today');
        return $this->eventDate < $now;
    }

    /**
     * Vérifier si l'événement est aujourd'hui
     */
    public function isToday(): bool
    {
        $now = new \DateTimeImmutable('today');
        return $this->eventDate->format('Y-m-d') === $now->format('Y-m-d');
    }

    /**
     * Vérifier si l'événement est à venir
     */
    public function isUpcoming(): bool
    {
        $now = new \DateTimeImmutable('today');
        return $this->eventDate > $now;
    }

    /**
     * Obtenir le nombre de jours avant l'événement
     */
    public function getDaysUntil(): int
    {
        $now = new \DateTimeImmutable('today');
        $diff = $now->diff($this->eventDate);
        return $diff->days * ($diff->invert ? -1 : 1);
    }
}
