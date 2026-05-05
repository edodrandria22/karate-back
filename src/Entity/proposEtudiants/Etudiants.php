<?php

namespace App\Entity\proposEtudiants;

use App\Entity\utils\BaseNom;
use App\Repository\proposEtudiants\EtudiantsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtudiantsRepository::class)]
class Etudiants extends BaseNom
{
    #[ORM\Column(type: "string", length: 255, nullable: true)]
    protected ?string $prenom = null;

    #[ORM\Column(type: 'date', nullable: true)]
    protected ?\DateTimeInterface $dateNaissance = null;

    #[ORM\ManyToOne(targetEntity: Sexes::class)]
    protected ?Sexes $sexe = null;

    #[ORM\ManyToOne(targetEntity: Propos::class)]
    protected ?Propos $propos = null;
    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeInterface $dateNaissance): self
    {
        $this->dateNaissance = $dateNaissance;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getSexe(): ?Sexes
    {
        return $this->sexe;
    }

    public function setSexe(?Sexes $sexe): self
    {
        $this->sexe = $sexe;
        return $this;
    }

    public function getPropos(): ?Propos
    {
        return $this->propos;
    }

    public function setPropos(?Propos $propos): self
    {
        $this->propos = $propos;
        return $this;
    }
}
