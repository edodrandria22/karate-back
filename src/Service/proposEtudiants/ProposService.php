<?php

namespace App\Service\proposEtudiants;

use App\Repository\proposEtudiants\ProposRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class ProposService extends BaseService
{
    private ProposRepository $repository;
    public function __construct(EntityManagerInterface $em, ProposRepository $repository)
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
