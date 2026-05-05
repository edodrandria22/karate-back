<?php

namespace App\Entity\proposEtudiants;

use App\Entity\utils\BaseEntite;
use App\Repository\proposEtudiants\CeinturesEtudiantsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CeinturesEtudiantsRepository::class)]
class CeinturesEtudiants extends BaseEntite
{
    #[ORM\ManyToOne(targetEntity: Etudiants::class)]
    private ?Etudiants $etudiant = null;
    
    #[ORM\ManyToOne(targetEntity: Ceintures::class)]
    private ?Ceintures $ceinture = null;
    
    #[ORM\Column(type: 'date')]                         
    private ?\DateTimeInterface $dateCeinture = null;
    
    public function getEtudiant(): ?Etudiants
    {
        return $this->etudiant;
    }

    
    public function setEtudiant(?Etudiants $etudiant): self
    {
        $this->etudiant = $etudiant;
        return $this;
    }
    
    public function getCeinture(): ?Ceintures
    {
        return $this->ceinture;
    }
    
    public function setCeinture(?Ceintures $ceinture): self
    {
        $this->ceinture = $ceinture;
        return $this;
    }
    public function getDateCeinture(): ?\DateTimeInterface
    {
        return $this->dateCeinture;
    }
    public function setDateCeinture(?\DateTimeInterface $dateCeinture): self
    {
        $this->dateCeinture = $dateCeinture;
        return $this;
    }
}
