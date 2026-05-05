<?php

namespace App\Entity\payments;

use App\Entity\utils\BaseEntite;
use Doctrine\ORM\Mapping as ORM;

#[ORM\MappedSuperclass]
abstract class BaseMontants extends BaseEntite
{
    #[ORM\Column(type: 'float')]
    private ?float $montant = null;
    
    #[ORM\ManyToOne(targetEntity: TypePayments::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypePayments $type = null;
    
    public function getMontant(): ?float
    {
        return $this->montant;
    }
    
    public function setMontant(float $montant): self
    {
        $this->montant = $montant;
        return $this;
    }
    
    public function getType(): ?TypePayments
    {
        return $this->type;
    }
    
    public function setType(TypePayments $type): self
    {
        $this->type = $type;
        return $this;
    }
}
