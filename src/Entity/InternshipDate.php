<?php

namespace App\Entity;

use App\Repository\InternshipDateRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InternshipDateRepository::class)]
class InternshipDate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $startDate = null;

    #[ORM\Column]
    private ?\DateTime $endDate = null;

    #[ORM\ManyToOne(inversedBy: 'internshipDates')]
    private ?InternshipSession $internshipSession = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getStartDate(): ?\DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTime $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTime
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTime $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getInternshipSession(): ?InternshipSession
    {
        return $this->internshipSession;
    }

    public function setInternshipSession(?InternshipSession $internshipSession): static
    {
        $this->internshipSession = $internshipSession;

        return $this;
    }
}
