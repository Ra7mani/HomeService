<?php

namespace App\Entity;

use App\Repository\ProfessionalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfessionalRepository::class)]
class Professional
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 100)]
    private ?string $city = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(type: 'text')]
    private ?string $bio = null;

    #[ORM\Column(length: 255)]
    private ?string $photo = null;

    #[ORM\Column]
    private ?int $experienceYears = null;

    #[ORM\Column(type: 'decimal', precision: 8, scale: 2)]
    private ?string $priceMin = null;

    #[ORM\Column(type: 'decimal', precision: 8, scale: 2)]
    private ?string $priceMax = null;

    #[ORM\Column]
    private bool $isVerified = false;

    #[ORM\Column]
    private bool $isAvailable = true;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'professionals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    #[ORM\OneToMany(targetEntity: Service::class, mappedBy: 'professional', cascade: ['persist', 'remove'])]
    private Collection $services;

    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'professional', cascade: ['persist', 'remove'])]
    private Collection $reviews;

    #[ORM\OneToMany(targetEntity: Booking::class, mappedBy: 'professional', cascade: ['persist', 'remove'])]
    private Collection $bookings;

    #[ORM\OneToMany(targetEntity: ProfessionalSchedule::class, mappedBy: 'professional', cascade: ['persist', 'remove'])]
    private Collection $schedules;

    public function __construct()
    {
        $this->services = new ArrayCollection();
        $this->reviews = new ArrayCollection();
        $this->bookings = new ArrayCollection();
        $this->schedules = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getFirstName(): ?string { return $this->firstName; }
    public function setFirstName(string $v): static { $this->firstName = $v; return $this; }

    public function getLastName(): ?string { return $this->lastName; }
    public function setLastName(string $v): static { $this->lastName = $v; return $this; }

    public function getFullName(): string { return $this->firstName . ' ' . $this->lastName; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $v): static { $this->email = $v; return $this; }

    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $v): static { $this->phone = $v; return $this; }

    public function getCity(): ?string { return $this->city; }
    public function setCity(string $v): static { $this->city = $v; return $this; }

    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $v): static { $this->address = $v; return $this; }

    public function getBio(): ?string { return $this->bio; }
    public function setBio(string $v): static { $this->bio = $v; return $this; }

    public function getPhoto(): ?string { return $this->photo; }
    public function setPhoto(string $v): static { $this->photo = $v; return $this; }

    public function getExperienceYears(): ?int { return $this->experienceYears; }
    public function setExperienceYears(int $v): static { $this->experienceYears = $v; return $this; }

    public function getPriceMin(): ?string { return $this->priceMin; }
    public function setPriceMin(string $v): static { $this->priceMin = $v; return $this; }

    public function getPriceMax(): ?string { return $this->priceMax; }
    public function setPriceMax(string $v): static { $this->priceMax = $v; return $this; }

    public function isVerified(): bool { return $this->isVerified; }
    public function setIsVerified(bool $v): static { $this->isVerified = $v; return $this; }

    public function isAvailable(): bool { return $this->isAvailable; }
    public function setIsAvailable(bool $v): static { $this->isAvailable = $v; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $v): static { $this->createdAt = $v; return $this; }

    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $v): static { $this->category = $v; return $this; }

    public function getServices(): Collection { return $this->services; }
    public function getReviews(): Collection { return $this->reviews; }
    public function getBookings(): Collection { return $this->bookings; }
    public function getSchedules(): Collection { return $this->schedules; }

    public function getAverageRating(): float
    {
        if ($this->reviews->isEmpty()) return 0.0;
        $total = array_sum($this->reviews->map(fn($r) => $r->getRating())->toArray());
        return round($total / $this->reviews->count(), 1);
    }
}
