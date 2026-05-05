<?php

namespace App\Entity\proposEtudiants\view;

use App\Entity\utils\BaseNom;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(readOnly: true)]
#[ORM\Table(name: 'v_ceintures_etudiants')]
class ViewCeinturesEtudiants extends BaseNom
{
    #[ORM\Column(name: 'etudiant_id', type: 'integer', nullable: false)]
    private ?int $etudiantId = null;

    #[ORM\Column(name: 'ceinture_id', type: 'integer', nullable: false)]
    private ?int $ceintureId = null;

    #[ORM\Column(name: 'date_ceinture', type: 'date', nullable: false)]
    private ?\DateTimeInterface $dateCeinture = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEtudiantId(): ?int
    {
        return $this->etudiantId;
    }

    public function getCeintureId(): ?int
    {
        return $this->ceintureId;
    }

    public function getDateCeinture(): ?\DateTimeInterface
    {
        return $this->dateCeinture;
    }

 
}