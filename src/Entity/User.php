<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Entité User - Représente un utilisateur de l'application
 * Gère l'authentification et les données personnelles
 */
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[UniqueEntity(fields: ['email'], message: 'Il existe déjà un compte avec cet email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $lastLoginAt = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isVerified = false;

    /**
     * @var Collection<int, PrayerDay>
     */
    #[ORM\OneToMany(targetEntity: PrayerDay::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $prayerDays;

    /**
     * @var Collection<int, MissedPrayer>
     */
    #[ORM\OneToMany(targetEntity: MissedPrayer::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $missedPrayers;

    /**
     * @var Collection<int, QuranProgress>
     */
    #[ORM\OneToMany(targetEntity: QuranProgress::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $quranProgress;

    /**
     * @var Collection<int, Habit>
     */
    #[ORM\OneToMany(targetEntity: Habit::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $habits;

    /**
     * @var Collection<int, Dhikr>
     */
    #[ORM\OneToMany(targetEntity: Dhikr::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $dhikrs;

    public function __construct()
    {
        $this->prayerDays = new ArrayCollection();
        $this->missedPrayers = new ArrayCollection();
        $this->quranProgress = new ArrayCollection();
        $this->habits = new ArrayCollection();
        $this->dhikrs = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // Clear temporary sensitive data if any
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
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

    public function getLastLoginAt(): ?\DateTimeImmutable
    {
        return $this->lastLoginAt;
    }

    public function setLastLoginAt(?\DateTimeImmutable $lastLoginAt): static
    {
        $this->lastLoginAt = $lastLoginAt;
        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;
        return $this;
    }

    /**
     * @return Collection<int, PrayerDay>
     */
    public function getPrayerDays(): Collection
    {
        return $this->prayerDays;
    }

    public function addPrayerDay(PrayerDay $prayerDay): static
    {
        if (!$this->prayerDays->contains($prayerDay)) {
            $this->prayerDays->add($prayerDay);
            $prayerDay->setUser($this);
        }
        return $this;
    }

    public function removePrayerDay(PrayerDay $prayerDay): static
    {
        if ($this->prayerDays->removeElement($prayerDay)) {
            if ($prayerDay->getUser() === $this) {
                $prayerDay->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, MissedPrayer>
     */
    public function getMissedPrayers(): Collection
    {
        return $this->missedPrayers;
    }

    public function addMissedPrayer(MissedPrayer $missedPrayer): static
    {
        if (!$this->missedPrayers->contains($missedPrayer)) {
            $this->missedPrayers->add($missedPrayer);
            $missedPrayer->setUser($this);
        }
        return $this;
    }

    public function removeMissedPrayer(MissedPrayer $missedPrayer): static
    {
        if ($this->missedPrayers->removeElement($missedPrayer)) {
            if ($missedPrayer->getUser() === $this) {
                $missedPrayer->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, QuranProgress>
     */
    public function getQuranProgress(): Collection
    {
        return $this->quranProgress;
    }

    public function addQuranProgress(QuranProgress $quranProgress): static
    {
        if (!$this->quranProgress->contains($quranProgress)) {
            $this->quranProgress->add($quranProgress);
            $quranProgress->setUser($this);
        }
        return $this;
    }

    public function removeQuranProgress(QuranProgress $quranProgress): static
    {
        if ($this->quranProgress->removeElement($quranProgress)) {
            if ($quranProgress->getUser() === $this) {
                $quranProgress->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Habit>
     */
    public function getHabits(): Collection
    {
        return $this->habits;
    }

    public function addHabit(Habit $habit): static
    {
        if (!$this->habits->contains($habit)) {
            $this->habits->add($habit);
            $habit->setUser($this);
        }
        return $this;
    }

    public function removeHabit(Habit $habit): static
    {
        if ($this->habits->removeElement($habit)) {
            if ($habit->getUser() === $this) {
                $habit->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Dhikr>
     */
    public function getDhikrs(): Collection
    {
        return $this->dhikrs;
    }

    public function addDhikr(Dhikr $dhikr): static
    {
        if (!$this->dhikrs->contains($dhikr)) {
            $this->dhikrs->add($dhikr);
            $dhikr->setUser($this);
        }
        return $this;
    }

    public function removeDhikr(Dhikr $dhikr): static
    {
        if ($this->dhikrs->removeElement($dhikr)) {
            if ($dhikr->getUser() === $this) {
                $dhikr->setUser(null);
            }
        }
        return $this;
    }
}
