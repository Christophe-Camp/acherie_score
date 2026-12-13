<?php

namespace App\Entity;

use App\Repository\ValeurDeNotationRepository;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ValeurDeNotationRepository::class)]
#[UniqueEntity(
    fields: ['grilleDeNotation', 'ordreAffichage'],
    message: 'Cet ordre est déjà utilisé dans cette grille de notation.'
)]
class ValeurDeNotation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $label = null;

    #[ORM\Column]
    private ?int $points = null;

    #[ORM\Column(length: 20)]
    private ?string $couleur = null;

    #[ORM\Column]
    #[Assert\Positive(message: "L'ordre d'affichage doit être supérieur à zéro.")]
    private ?int $ordreAffichage = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    // Une valeur de notation appartient à une seule grille
    #[ORM\ManyToOne(inversedBy: 'valeurDeNotations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GrilleDeNotation $grilleDeNotation = null;

    #[ORM\OneToMany(mappedBy: 'valeurDeNotation', targetEntity: Score::class)]
    private Collection $scores;

    public function __construct()
    {
        $this->scores = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getPoints(): ?int
    {
        return $this->points;
    }

    public function setPoints(int $points): static
    {
        $this->points = $points;

        return $this;
    }

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(string $couleur): static
    {
        $this->couleur = $couleur;

        return $this;
    }

    public function getOrdreAffichage(): ?int
    {
        return $this->ordreAffichage;
    }

    public function setOrdreAffichage(int $ordreAffichage): static
    {
        $this->ordreAffichage = $ordreAffichage;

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

    public function getGrilleDeNotation(): ?GrilleDeNotation
    {
        return $this->grilleDeNotation;
    }

    public function setGrilleDeNotation(?GrilleDeNotation $grilleDeNotation): static
    {
        $this->grilleDeNotation = $grilleDeNotation;

        return $this;
    }

    /**
     * Récupérer les scores associés à cette valeur de notation
     */
    public function getScores(): Collection
    {
        return $this->scores;
    }

    /**
     * Ajouter un score à cette valeur de notation
     */
    public function addScore(Score $score): static
    {
        if (!$this->scores->contains($score)) {
            $this->scores->add($score);
            $score->setValeurDeNotation($this);
        }

        return $this;
    }
}
