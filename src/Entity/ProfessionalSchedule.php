<?php

namespace App\Entity;

use App\Repository\ProfessionalScheduleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfessionalScheduleRepository::class)]
class ProfessionalSchedule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $dayOfWeek = null;

    #[ORM\Column(type: 'time')]
    private ?\DateTimeInterface $startTime = null;

    #[ORM\Column(type: 'time')]
    private ?\DateTimeInterface $endTime = null;

    #[ORM\Column]
    private bool $isAvailable = true;

    #[ORM\ManyToOne(targetEntity: Professional::class, inversedBy: 'schedules')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professional $professional = null;

    public function getId(): ?int { return $this->id; }

    public function getDayOfWeek(): ?int { return $this->dayOfWeek; }
    public function setDayOfWeek(int $v): static { $this->dayOfWeek = $v; return $this; }

    public function getStartTime(): ?\DateTimeInterface { return $this->startTime; }
    public function setStartTime(\DateTimeInterface $v): static { $this->startTime = $v; return $this; }

    public function getEndTime(): ?\DateTimeInterface { return $this->endTime; }
    public function setEndTime(\DateTimeInterface $v): static { $this->endTime = $v; return $this; }

    public function isAvailable(): bool { return $this->isAvailable; }
    public function setIsAvailable(bool $v): static { $this->isAvailable = $v; return $this; }

    public function getProfessional(): ?Professional { return $this->professional; }
    public function setProfessional(?Professional $v): static { $this->professional = $v; return $this; }
}
