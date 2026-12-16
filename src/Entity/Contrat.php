<?php

namespace App\Entity;

use App\Repository\ContratRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContratRepository::class)]
class Contrat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $status = null;

    #[ORM\Column]
    private ?bool $deplacement = null;

    #[ORM\Column]
    private ?bool $transportFeeTaken = null;

    #[ORM\Column]
    private ?bool $lunckTaken = null;

    #[ORM\Column]
    private ?bool $hostTaken = null;

    #[ORM\Column]
    private ?bool $bonus = null;

    #[ORM\Column]
    private array $workHours = [];

    #[ORM\Column(length: 255)]
    private ?string $plannedActivities = null;

    #[ORM\Column(length: 255)]
    private ?string $sharingToken = null;

    #[ORM\Column]
    private ?\DateTime $tokenExpDate = null;

    #[ORM\Column(length: 255)]
    private ?string $pdfUnsigned = null;

    #[ORM\Column(length: 255)]
    private ?string $pdfSigned = null;

    #[ORM\Column(length: 255)]
    private ?string $addressInternship = null;

    #[ORM\Column(length: 255)]
    private ?string $postalCodeInternship = null;

    #[ORM\Column(length: 255)]
    private ?string $cityInternship = null;

    #[ORM\Column(length: 255)]
    private ?string $countryInternship = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?organisation $organisations = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?tutor $tutors = null;

    /**
     * @var Collection<int, contratDate>
     */
    #[ORM\OneToMany(targetEntity: contratDate::class, mappedBy: 'contrat')]
    private Collection $contratdates;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?etudiant $etudiants = null;

    #[ORM\ManyToOne(inversedBy: 'contrats')]
    private ?internshipSession $internshipSessions = null;

    public function __construct()
    {
        $this->contratdates = new ArrayCollection();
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

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function isDeplacement(): ?bool
    {
        return $this->deplacement;
    }

    public function setDeplacement(bool $deplacement): static
    {
        $this->deplacement = $deplacement;

        return $this;
    }

    public function isTransportFeeTaken(): ?bool
    {
        return $this->transportFeeTaken;
    }

    public function setTransportFeeTaken(bool $transportFeeTaken): static
    {
        $this->transportFeeTaken = $transportFeeTaken;

        return $this;
    }

    public function isLunckTaken(): ?bool
    {
        return $this->lunckTaken;
    }

    public function setLunckTaken(bool $lunckTaken): static
    {
        $this->lunckTaken = $lunckTaken;

        return $this;
    }

    public function isHostTaken(): ?bool
    {
        return $this->hostTaken;
    }

    public function setHostTaken(bool $hostTaken): static
    {
        $this->hostTaken = $hostTaken;

        return $this;
    }

    public function isBonus(): ?bool
    {
        return $this->bonus;
    }

    public function setBonus(bool $bonus): static
    {
        $this->bonus = $bonus;

        return $this;
    }

    public function getWorkHours(): array
    {
        return $this->workHours;
    }

    public function setWorkHours(array $workHours): static
    {
        $this->workHours = $workHours;

        return $this;
    }

    public function getPlannedActivities(): ?string
    {
        return $this->plannedActivities;
    }

    public function setPlannedActivities(string $plannedActivities): static
    {
        $this->plannedActivities = $plannedActivities;

        return $this;
    }

    public function getSharingToken(): ?string
    {
        return $this->sharingToken;
    }

    public function setSharingToken(string $sharingToken): static
    {
        $this->sharingToken = $sharingToken;

        return $this;
    }

    public function getTokenExpDate(): ?\DateTime
    {
        return $this->tokenExpDate;
    }

    public function setTokenExpDate(\DateTime $tokenExpDate): static
    {
        $this->tokenExpDate = $tokenExpDate;

        return $this;
    }

    public function getPdfUnsigned(): ?string
    {
        return $this->pdfUnsigned;
    }

    public function setPdfUnsigned(string $pdfUnsigned): static
    {
        $this->pdfUnsigned = $pdfUnsigned;

        return $this;
    }

    public function getPdfSigned(): ?string
    {
        return $this->pdfSigned;
    }

    public function setPdfSigned(string $pdfSigned): static
    {
        $this->pdfSigned = $pdfSigned;

        return $this;
    }

    public function getAddressInternship(): ?string
    {
        return $this->addressInternship;
    }

    public function setAddressInternship(string $addressInternship): static
    {
        $this->addressInternship = $addressInternship;

        return $this;
    }

    public function getPostalCodeInternship(): ?string
    {
        return $this->postalCodeInternship;
    }

    public function setPostalCodeInternship(string $postalCodeInternship): static
    {
        $this->postalCodeInternship = $postalCodeInternship;

        return $this;
    }

    public function getCityInternship(): ?string
    {
        return $this->cityInternship;
    }

    public function setCityInternship(string $cityInternship): static
    {
        $this->cityInternship = $cityInternship;

        return $this;
    }

    public function getCountryInternship(): ?string
    {
        return $this->countryInternship;
    }

    public function setCountryInternship(string $countryInternship): static
    {
        $this->countryInternship = $countryInternship;

        return $this;
    }

    public function getOrganisations(): ?organisation
    {
        return $this->organisations;
    }

    public function setOrganisations(?organisation $organisations): static
    {
        $this->organisations = $organisations;

        return $this;
    }

    public function getTutors(): ?tutor
    {
        return $this->tutors;
    }

    public function setTutors(?tutor $tutors): static
    {
        $this->tutors = $tutors;

        return $this;
    }

    /**
     * @return Collection<int, contratDate>
     */
    public function getContratdates(): Collection
    {
        return $this->contratdates;
    }

    public function addContratdate(contratDate $contratdate): static
    {
        if (!$this->contratdates->contains($contratdate)) {
            $this->contratdates->add($contratdate);
            $contratdate->setContrat($this);
        }

        return $this;
    }

    public function removeContratdate(contratDate $contratdate): static
    {
        if ($this->contratdates->removeElement($contratdate)) {
            // set the owning side to null (unless already changed)
            if ($contratdate->getContrat() === $this) {
                $contratdate->setContrat(null);
            }
        }

        return $this;
    }

    public function getEtudiants(): ?etudiant
    {
        return $this->etudiants;
    }

    public function setEtudiants(?etudiant $etudiants): static
    {
        $this->etudiants = $etudiants;

        return $this;
    }

    public function getInternshipSessions(): ?internshipSession
    {
        return $this->internshipSessions;
    }

    public function setInternshipSessions(?internshipSession $internshipSessions): static
    {
        $this->internshipSessions = $internshipSessions;

        return $this;
    }
}
