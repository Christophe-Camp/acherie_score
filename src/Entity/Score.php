<?php

namespace App\Entity;

use App\Repository\ScoreRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ScoreRepository::class)]
#[ORM\Table(name: 'score')]
#[ORM\UniqueConstraint(
    name: 'UNIQ_SCORE_PARTICIPANT_CIBLE_FLECHE',
    columns: ['participant_id', 'cible_id', 'numero_fleche']
)]
class Score
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Numéro de la flèche enregistrée
    #[ORM\Column]
    private ?int $numeroFleche = null;

    // Nombre de points obtenus
    #[ORM\Column]
    private ?int $point = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // Un score appartient à un participant
    #[ORM\ManyToOne(inversedBy: 'scores')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Participant $participant = null;

    // Un score concerne une cible
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cible $cible = null;

    // Un score utilise une valeur de notation
    #[ORM\ManyToOne(inversedBy: 'scores')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ValeurDeNotation $valeurDeNotation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroFleche(): ?int
    {
        return $this->numeroFleche;
    }

    public function setNumeroFleche(int $numeroFleche): static
    {
        $this->numeroFleche = $numeroFleche;

        return $this;
    }

    public function getPoint(): ?int
    {
        return $this->point;
    }

    public function setPoint(int $point): static
    {
        $this->point = $point;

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

    public function getParticipant(): ?Participant
    {
        return $this->participant;
    }

    public function setParticipant(?Participant $participant): static
    {
        $this->participant = $participant;

        return $this;
    }

    public function getCible(): ?Cible
    {
        return $this->cible;
    }

    public function setCible(?Cible $cible): static
    {
        $this->cible = $cible;

        return $this;
    }

    public function getValeurDeNotation(): ?ValeurDeNotation
    {
        return $this->valeurDeNotation;
    }

    public function setValeurDeNotation(?ValeurDeNotation $valeurDeNotation): static
    {
        $this->valeurDeNotation = $valeurDeNotation;

        return $this;
    }
}
