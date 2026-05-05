<?php

namespace App\Service\proposEtudiants;

use App\Repository\proposEtudiants\PhotoEtudiantsRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class PhotoEtudiantsService extends BaseService
{
    private PhotoEtudiantsRepository $repository;
    public function __construct(EntityManagerInterface $em, PhotoEtudiantsRepository $repository)
    {
        $this->em = $em;
        $this->repository = $repository;
    
         parent::__construct($em);
    }
    protected function getRepository()
    {
        return $this->repository;
    }

    
    
}
