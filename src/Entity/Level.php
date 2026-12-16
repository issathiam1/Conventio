<?php

namespace App\Entity;

use App\Repository\LevelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LevelRepository::class)]
class Level
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $levelCode = null;

    #[ORM\Column(length: 255)]
    private ?string $levelName = null;

    #[ORM\ManyToOne(inversedBy: 'levels')]
    private ?ProfessorLevel $professorLevel = null;

    /**
     * @var Collection<int, InternshipSession>
     */
    #[ORM\OneToMany(targetEntity: InternshipSession::class, mappedBy: 'levels')]
    private Collection $internshipSessions;

    /**
     * @var Collection<int, etudiant>
     */
    #[ORM\OneToMany(targetEntity: etudiant::class, mappedBy: 'level')]
    private Collection $etudiants;

    public function __construct()
    {
        $this->internshipSessions = new ArrayCollection();
        $this->etudiants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getLevelCode(): ?string
    {
        return $this->levelCode;
    }

    public function setLevelCode(string $levelCode): static
    {
        $this->levelCode = $levelCode;

        return $this;
    }

    public function getLevelName(): ?string
    {
        return $this->levelName;
    }

    public function setLevelName(string $levelName): static
    {
        $this->levelName = $levelName;

        return $this;
    }

    public function getProfessorLevel(): ?ProfessorLevel
    {
        return $this->professorLevel;
    }

    public function setProfessorLevel(?ProfessorLevel $professorLevel): static
    {
        $this->professorLevel = $professorLevel;

        return $this;
    }

    /**
     * @return Collection<int, InternshipSession>
     */
    public function getInternshipSessions(): Collection
    {
        return $this->internshipSessions;
    }

    public function addInternshipSession(InternshipSession $internshipSession): static
    {
        if (!$this->internshipSessions->contains($internshipSession)) {
            $this->internshipSessions->add($internshipSession);
            $internshipSession->setLevels($this);
        }

        return $this;
    }

    public function removeInternshipSession(InternshipSession $internshipSession): static
    {
        if ($this->internshipSessions->removeElement($internshipSession)) {
            // set the owning side to null (unless already changed)
            if ($internshipSession->getLevels() === $this) {
                $internshipSession->setLevels(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, etudiant>
     */
    public function getEtudiants(): Collection
    {
        return $this->etudiants;
    }

    public function addEtudiant(etudiant $etudiant): static
    {
        if (!$this->etudiants->contains($etudiant)) {
            $this->etudiants->add($etudiant);
            $etudiant->setLevel($this);
        }

        return $this;
    }

    public function removeEtudiant(etudiant $etudiant): static
    {
        if ($this->etudiants->removeElement($etudiant)) {
            // set the owning side to null (unless already changed)
            if ($etudiant->getLevel() === $this) {
                $etudiant->setLevel(null);
            }
        }

        return $this;
    }
}
