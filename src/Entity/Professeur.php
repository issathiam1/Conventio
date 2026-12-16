<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Professeur extends User
{
    #[ORM\ManyToOne(inversedBy: 'professeurs')]
    private ?ProfessorLevel $professorLevels = null;

    #[Assert\Regex(
        pattern: '/@ac-grenoble\.fr$/i',
        message: "l'email doit être au format @ac-grenoble.fr",
    )]
    public function getEmail(): ?string
    {
        return parent::getEmail();
    }

    public function getProfessorLevels(): ?ProfessorLevel
    {
        return $this->professorLevels;
    }

    public function setProfessorLevels(?ProfessorLevel $professorLevels): static
    {
        $this->professorLevels = $professorLevels;

        return $this;
    }
}
