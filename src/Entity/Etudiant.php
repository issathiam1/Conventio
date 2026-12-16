<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Etudiant extends User
{
    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'etudiants')]
    private Collection $contrats;

    #[ORM\ManyToOne(inversedBy: 'etudiants')]
    private ?Level $level = null;

    public function __construct()
    {
        $this->contrats = new ArrayCollection();
    }

    #[Assert\Regex(
        pattern: '/@lycee-faure\.fr$/i',
        message: "l'email doit être au format @lycee-faure.fr",
    )]
    public function getEmail(): ?string
    {
        return parent::getEmail();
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
            $contrat->setEtudiants($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getEtudiants() === $this) {
                $contrat->setEtudiants(null);
            }
        }

        return $this;
    }

    public function getLevel(): ?Level
    {
        return $this->level;
    }

    public function setLevel(?Level $level): static
    {
        $this->level = $level;

        return $this;
    }
}
