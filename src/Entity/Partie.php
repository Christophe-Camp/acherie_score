<?php

namespace App\Entity;

use App\Repository\PartieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartieRepository::class)]
class Partie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $nombreDeCibles = null;

    #[ORM\Column]
    private ?int $flechesParCible = null;

    #[ORM\Column(length: 30)]
    private ?string $statu = null;

    #[ORM\Column(length: 100)]
    private ?string $jetonDePartage = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // Une partie peut avoir plusieurs participants
    #[ORM\OneToMany(mappedBy: 'partie', targetEntity: Participant::class)]
    private Collection $participants;

    // Une partie possède plusieurs grilles de notation
    #[ORM\OneToMany(mappedBy: 'partie', targetEntity: GrilleDeNotation::class)]
    private Collection $grillesDeNotation;

    /**
     * @var Collection<int, Cible>
     */
    #[ORM\OneToMany(targetEntity: Cible::class, mappedBy: 'partie')]
    private Collection $cibles;

    public function __construct()
    {
        // Initialiser la collection des participants
        $this->participants = new ArrayCollection();

        // Initialiser la collection des grilles de notation
        $this->grillesDeNotation = new ArrayCollection();
        $this->cibles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getNombreDeCibles(): ?int
    {
        return $this->nombreDeCibles;
    }

    public function setNombreDeCibles(int $nombreDeCibles): static
    {
        $this->nombreDeCibles = $nombreDeCibles;

        return $this;
    }

    public function getFlechesParCible(): ?int
    {
        return $this->flechesParCible;
    }

    public function setFlechesParCible(int $flechesParCible): static
    {
        $this->flechesParCible = $flechesParCible;

        return $this;
    }

    public function getStatu(): ?string
    {
        return $this->statu;
    }

    public function setStatu(string $statu): static
    {
        $this->statu = $statu;

        return $this;
    }

    public function getJetonDePartage(): ?string
    {
        return $this->jetonDePartage;
    }

    public function setJetonDePartage(string $jetonDePartage): static
    {
        $this->jetonDePartage = $jetonDePartage;

        return $this;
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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * @return Collection<int, Participant>
     */
    public function getParticipants(): Collection
    {
        return $this->participants;
    }

    public function addParticipant(Participant $participant): static
    {
        if (!$this->participants->contains($participant)) {
            $this->participants->add($participant);
            $participant->setPartie($this);
        }

        return $this;
    }

    public function removeParticipant(Participant $participant): static
    {
        $this->participants->removeElement($participant);

        return $this;
    }

    /**
     * @return Collection<int, GrilleDeNotation>
     */
    public function getGrillesDeNotation(): Collection
    {
        return $this->grillesDeNotation;
    }

    public function addGrilleDeNotation(GrilleDeNotation $grille): static
    {
        if (!$this->grillesDeNotation->contains($grille)) {
            $this->grillesDeNotation->add($grille);
            $grille->setPartie($this);
        }

        return $this;
    }

    public function removeGrilleDeNotation(GrilleDeNotation $grille): static
    {
        $this->grillesDeNotation->removeElement($grille);

        return $this;
    }

    /**
     * @return Collection<int, Cible>
     */
    public function getCibles(): Collection
    {
        return $this->cibles;
    }

    public function addCible(Cible $cible): static
    {
        if (!$this->cibles->contains($cible)) {
            $this->cibles->add($cible);
            $cible->setPartie($this);
        }

        return $this;
    }

    public function removeCible(Cible $cible): static
    {
        $this->cibles->removeElement($cible);

        return $this;
    }
}
