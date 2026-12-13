<?php

namespace App\Entity;

use App\Repository\ParticipantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParticipantRepository::class)]
class Participant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 20)]
    private ?string $sex = null;

    #[ORM\Column(length: 20)]
    private ?string $categorie = null;

    #[ORM\Column]
    private ?int $cibleDepart = null;

    #[ORM\Column(length: 30)]
    private ?string $statu = null;

    // Nombre de cibles validées par le participant
    #[ORM\Column(options: ['default' => 0])]
    private int $nombreCiblesValidees = 0;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'participants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Partie $partie = null;

    #[ORM\OneToMany(mappedBy: 'participant', targetEntity: Score::class)]
    private Collection $scores;

    public function __construct()
    {
        $this->scores = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getSex(): ?string
    {
        return $this->sex;
    }

    public function setSex(string $sex): static
    {
        $this->sex = $sex;

        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getCibleDepart(): ?int
    {
        return $this->cibleDepart;
    }

    public function setCibleDepart(int $cibleDepart): static
    {
        $this->cibleDepart = $cibleDepart;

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

    /**
     * Récupérer le nombre de cibles validées
     */
    public function getNombreCiblesValidees(): int
    {
        return $this->nombreCiblesValidees;
    }

    /**
     * Modifier le nombre de cibles validées
     */
    public function setNombreCiblesValidees(int $nombreCiblesValidees): static
    {
        $this->nombreCiblesValidees = $nombreCiblesValidees;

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

    public function getPartie(): ?Partie
    {
        return $this->partie;
    }

    public function setPartie(?Partie $partie): static
    {
        $this->partie = $partie;

        return $this;
    }

    /**
     * Récupérer les scores du participant
     */
    public function getScores(): Collection
    {
        return $this->scores;
    }

    /**
     * Ajouter un score au participant
     */
    public function addScore(Score $score): static
    {
        if (!$this->scores->contains($score)) {
            $this->scores->add($score);
            $score->setParticipant($this);
        }

        return $this;
    }

    public function removeScore(Score $score): static
    {
        $this->scores->removeElement($score);

        return $this;
    }
}
