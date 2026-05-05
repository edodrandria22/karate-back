<?php

namespace App\Service\proposEtudiants;

use App\Repository\proposEtudiants\CeinturesEtudiantsRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class CeinturesEtudiantsService extends BaseService
{
    private CeinturesEtudiantsRepository $repository;
    public function __construct(EntityManagerInterface $em, CeinturesEtudiantsRepository $repository)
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
