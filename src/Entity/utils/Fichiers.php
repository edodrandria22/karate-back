<?php

namespace App\Entity\utils;

use App\Entity\proposEtudiants\Etudiants;
use App\Repository\FichiersRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;


#[ORM\Entity(repositoryClass: FichiersRepository::class)]
class Fichiers extends BaseEntite
{
    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column(type: Types::BLOB, nullable: true)]
    private $binaire = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\ManyToOne(targetEntity: Etudiants::class, inversedBy: 'fichiers')]
    #[ORM\JoinColumn(nullable: true, onDelete: "CASCADE")]
    private ?Etudiants $etudiant = null;

    // ----- Getters & Setters -----

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getBinaire()
    {
        return $this->binaire;
    }

    public function setBinaire($binaire): static
    {
        $this->binaire = $binaire;
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getEtudiant(): ?Etudiants
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Etudiants $etudiant): static
    {
        $this->etudiant = $etudiant;
        return $this;
    }

    public function toArray(array $exclude = []): array
    {
        // Le binaire n'est jamais inclus dans le JSON — utiliser /fichiers/{id}/download
        return parent::toArray(array_merge($exclude, ['binaire', 'message']));
    }
}
