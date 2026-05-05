<?php

namespace App\Entity\payments;

use App\Entity\payments\BaseMontants;
use App\Repository\payments\PaymentsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentsRepository::class)]
class Payments extends BaseMontants
{
    #[ORM\Column(type: 'integer')]
    private ?int $mois = null;
    
    #[ORM\Column(type: 'integer')]
    private ?int $annee = null;
    
    public function getMois(): ?int
    {
        return $this->mois;
    }
    
    public function setMois(?int $mois): self
    {
        $this->mois = $mois;
        return $this;
    }
    
    public function getAnnee(): ?int
    {
        return $this->annee;
    }
    
    public function setAnnee(?int $annee): self
    {
        $this->annee = $annee;
        return $this;
    }
    
}