<?php

namespace App\Dto\proposEtudiants;

use Symfony\Component\Validator\Constraints as Assert;

class EtudiantsDto
{
    #[Assert\NotBlank(message: "Le nom est obligatoire.")]
    public ?string $name = null;

    #[Assert\NotBlank(message: "Le prénom est obligatoire.")]
    public ?string $prenom = null;

    #[Assert\NotBlank(message: "La date de naissance est obligatoire.")]
    public ?\DateTimeInterface $dateNaissance = null;

    #[Assert\NotBlank(message: "L'ID du sexe est obligatoire.")]
    #[Assert\Positive(message: "L'ID du sexe doit être positif.")]
    #[Assert\Type(
        type: 'integer',
        message: "L'identifiant du sexe doit être un entier."
    )]
    public ?int $idSexe = null;
    public ?string $pere = null;
    
    public ?string $mere = null;
    
    #[Assert\NotBlank(message: "Le contact est obligatoire.")]
    public ?string $contact = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function getIdSexe(): ?int
    {
        return $this->idSexe;
    }
    
    public function getPere(): ?string
    {
        return $this->pere;
    }
    
    public function getMere(): ?string
    {
        return $this->mere;
    }
    
    public function getContact(): ?string
    {
        return $this->contact;
    }
}
