<?php

namespace App\Entity;

use App\Repository\InternshipSessionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InternshipSessionRepository::class)]
class InternshipSession
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $schoolYear = null;

    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'internshipSessions')]
    private Collection $contrats;

    #[ORM\ManyToOne(inversedBy: 'internshipSessions')]
    private ?Level $levels = null;

    /**
     * @var Collection<int, internshipdate>
     */
    #[ORM\OneToMany(targetEntity: internshipdate::class, mappedBy: 'internshipSession')]
    private Collection $internshipDates;

    public function __construct()
    {
        $this->contrats = new ArrayCollection();
        $this->internshipDates = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getSchoolYear(): ?\DateTime
    {
        return $this->schoolYear;
    }

    public function setSchoolYear(\DateTime $schoolYear): static
    {
        $this->schoolYear = $schoolYear;

        return $this;
    }

    /**
     * @return Collection<int, Contrat>
     */
    public function getContrats(): Collection
    {
        return $this->contrats;
    }

    public function addContrat(Contrat $contrat): static
    {
        if (!$this->contrats->contains($contrat)) {
            $this->contrats->add($contrat);
            $contrat->setInternshipSessions($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getInternshipSessions() === $this) {
                $contrat->setInternshipSessions(null);
            }
        }

        return $this;
    }

    public function getLevels(): ?Level
    {
        return $this->levels;
    }

    public function setLevels(?Level $levels): static
    {
        $this->levels = $levels;

        return $this;
    }

    /**
     * @return Collection<int, internshipdate>
     */
    public function getInternshipDates(): Collection
    {
        return $this->internshipDates;
    }

    public function addInternshipDate(internshipdate $internshipDate): static
    {
        if (!$this->internshipDates->contains($internshipDate)) {
            $this->internshipDates->add($internshipDate);
            $internshipDate->setInternshipSession($this);
        }

        return $this;
    }

    public function removeInternshipDate(internshipdate $internshipDate): static
    {
        if ($this->internshipDates->removeElement($internshipDate)) {
            // set the owning side to null (unless already changed)
            if ($internshipDate->getInternshipSession() === $this) {
                $internshipDate->setInternshipSession(null);
            }
        }

        return $this;
    }
}
