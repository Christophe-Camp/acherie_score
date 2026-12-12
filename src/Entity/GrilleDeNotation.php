<?php

namespace App\Entity;

use App\Repository\GrilleDeNotationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GrilleDeNotationRepository::class)]
class GrilleDeNotation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    // Une grille appartient à une seule partie
    #[ORM\ManyToOne(inversedBy: 'grillesDeNotation')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Partie $partie = null;

    // Une grille possède plusieurs valeurs de notation
    #[ORM\OneToMany(mappedBy: 'grilleDeNotation', targetEntity: ValeurDeNotation::class)]
    private Collection $valeurDeNotations;

    /**
     * @var Collection<int, Cible>
     */
    #[ORM\OneToMany(targetEntity: Cible::class, mappedBy: 'grilleDeNotation')]
    private Collection $cibles;

    public function __construct()
    {
        $this->valeurDeNotations = new ArrayCollection();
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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
    // Récupérer la partie associée à la grille
    public function getPartie(): ?Partie
    {
        return $this->partie;
    }

    // Définir la partie associée à la grille
    public function setPartie(?Partie $partie): static
    {
        $this->partie = $partie;

        return $this;
    }

    /**
     * @return Collection<int, ValeurDeNotation>
     */
    public function getValeurDeNotations(): Collection
    {
        return $this->valeurDeNotations;
    }

    // Ajouter une valeur de notation à la grille
    public function addValeurDeNotation(ValeurDeNotation $valeur): static
    {
        if (!$this->valeurDeNotations->contains($valeur)) {
            $this->valeurDeNotations->add($valeur);
            $valeur->setGrilleDeNotation($this);
        }

        return $this;
    }

    // Retirer une valeur de notation de la grille
    public function removeValeurDeNotation(ValeurDeNotation $valeur): static
    {
        $this->valeurDeNotations->removeElement($valeur);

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
            $cible->setGrilleDeNotation($this);
        }

        return $this;
    }

    public function removeCible(Cible $cible): static
    {
        $this->cibles->removeElement($cible);

        return $this;
    }
}
