<?php

namespace App\Service\proposEtudiants;

use App\Repository\proposEtudiants\CeinturesRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class CeinturesService extends BaseService
{
    private CeinturesRepository $repository;
    public function __construct(EntityManagerInterface $em, CeinturesRepository $repository)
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
