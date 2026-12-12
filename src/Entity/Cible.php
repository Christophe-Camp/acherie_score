<?php

namespace App\Entity;

use App\Repository\CibleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CibleRepository::class)]
class Cible
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $numero = null;

    #[ORM\ManyToOne(inversedBy: 'cibles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Partie $partie = null;

    #[ORM\ManyToOne(inversedBy: 'cibles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GrilleDeNotation $grilleDeNotation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getPartie(): ?Partie
    {
        return $this->partie;
    }

    public function setPartie(?Partie $partie): static
    {
        $this->partie = $partie;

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
}
