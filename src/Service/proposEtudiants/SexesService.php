<?php

namespace App\Service\proposEtudiants;

use App\Repository\proposEtudiants\SexesRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class SexesService extends BaseService
{
    private SexesRepository $repository;
    public function __construct(EntityManagerInterface $em, SexesRepository $repository)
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
