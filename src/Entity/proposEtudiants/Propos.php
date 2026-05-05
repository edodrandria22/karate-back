<?php

namespace App\Entity\proposEtudiants;

use App\Entity\utils\BaseEntite;
use App\Repository\proposEtudiants\ProposRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProposRepository::class)]
class Propos extends BaseEntite
{
    #[ORM\Column(type: "string", length: 255, nullable: true)]
    protected ?string $pere = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    protected ?string $mere = null;
    #[ORM\Column(type: "string", length: 255)]
    protected ?string $contact = null;
    
    public function getPere(): ?string
    {
        return $this->pere;
    }

    public function setPere(?string $pere): self
    {
        $this->pere = $pere;

        return $this;
    }

    public function getMere(): ?string
    {
        return $this->mere;
    }

    public function setMere(?string $mere): self
    {
        $this->mere = $mere;

        return $this;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(string $contact): self
    {
        $this->contact = $contact;

        return $this;
    }
}
