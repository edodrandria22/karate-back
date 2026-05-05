<?php

namespace App\Entity\proposEtudiants;

use App\Entity\utils\BaseEntite;
use App\Entity\utils\Fichiers;
use App\Repository\proposEtudiants\PhotoEtudiantsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PhotoEtudiantsRepository::class)]
class PhotoEtudiants extends BaseEntite
{
    #[ORM\ManyToOne(targetEntity: Etudiants::class)]
    protected ?Etudiants $etudiant = null;
    #[ORM\ManyToOne(targetEntity: Fichiers::class)]
    protected ?Fichiers $photo = null;

    public function getEtudiant(): ?Etudiants
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Etudiants $etudiant): self
    {
        $this->etudiant = $etudiant;
        return $this;
    }

    public function getPhoto(): ?Fichiers
    {
        return $this->photo;
    }

    public function setPhoto(?Fichiers $photo): self
    {
        $this->photo = $photo;
        return $this;
    }
}
