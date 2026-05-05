<?php

namespace App\Entity\utils;

use Doctrine\ORM\Mapping as ORM;

#[ORM\MappedSuperclass]
abstract class BaseGrade extends BaseNom
{
    #[ORM\Column(type: "integer")]
    protected ?int $grade = null;

    public function getGrade(): ?int
    {
        return $this->grade;
    }

}