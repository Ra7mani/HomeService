<?php

namespace App\Entity;

use App\Repository\ServiceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
class Service
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 8, scale: 2)]
    private ?string $price = null;

    #[ORM\Column]
    private ?int $duration = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $icon = null;

    #[ORM\ManyToOne(targetEntity: Professional::class, inversedBy: 'services')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professional $professional = null;

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; }
    public function setName(string $v): static { $this->name = $v; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $v): static { $this->description = $v; return $this; }

    public function getPrice(): ?string { return $this->price; }
    public function setPrice(string $v): static { $this->price = $v; return $this; }

    public function getDuration(): ?int { return $this->duration; }
    public function setDuration(int $v): static { $this->duration = $v; return $this; }

    public function getIcon(): ?string { return $this->icon; }
    public function setIcon(?string $v): static { $this->icon = $v; return $this; }

    public function getProfessional(): ?Professional { return $this->professional; }
    public function setProfessional(?Professional $v): static { $this->professional = $v; return $this; }
}
