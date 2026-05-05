<?php

namespace App\Service\proposEtudiants;

use App\Dto\proposEtudiants\EtudiantsDto;
use App\Dto\utils\ConditionCriteria;
use App\Entity\proposEtudiants\Etudiants;
use App\Entity\proposEtudiants\Propos;
use App\Repository\proposEtudiants\EtudiantsRepository;
use App\Service\proposEtudiants\view\ViewCeinturesEtudiantsService;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class EtudiantsService extends BaseService
{
    private EtudiantsRepository $repository;
    private SexesService $sexeService;
    private ProposService $proposService;
    private ViewCeinturesEtudiantsService $viewCeinturesEtudiantsService;
    public function __construct(EntityManagerInterface $em, EtudiantsRepository $repository, SexesService $sexeService, ProposService $proposService, ViewCeinturesEtudiantsService $viewCeinturesEtudiantsService)
    {
        $this->em = $em;
        $this->repository = $repository;
        $this->sexeService = $sexeService;
        $this->proposService = $proposService;
        $this->viewCeinturesEtudiantsService = $viewCeinturesEtudiantsService;
    
         parent::__construct($em);
    }
    protected function getRepository()
    {
        return $this->repository;
    }
    public function rechercheEtudiantExacte($nom, $prenom): ?Etudiants
    {
        $nomMajuscule = mb_strtoupper($nom, 'UTF-8');
        $prenom = mb_convert_case($prenom, MB_CASE_TITLE, "UTF-8");
        $conditions = [
            new ConditionCriteria('name', $nomMajuscule, '='),
            new ConditionCriteria('prenom', $prenom, '='),
        ];
        
        $result = $this->search($conditions);
        return $result[0] ?? null;
        
    }
    public function saveDto(EtudiantsDto $dto)
    {
        $nomMajuscule = mb_strtoupper($dto->name, 'UTF-8');
        $prenom = mb_convert_case($dto->prenom, MB_CASE_TITLE, "UTF-8");
        $etudiant = $this->rechercheEtudiantExacte($nomMajuscule, $prenom);
        if ($etudiant) {
            throw new \Exception('Étudiant déjà existant');
        }
        $this->em->beginTransaction();
        $sexe = $this->sexeService->getVerifierById($dto->idSexe);
        try {
            $propos = new Propos();
            $propos->setContact($dto->contact);
            $propos->setMere($dto->mere);
            $propos->setPere($dto->pere);
            $this->proposService->save($propos);

            $etudiant = new Etudiants();
            $etudiant->setPropos($propos);
            $etudiant->setSexe($sexe);
            $etudiant->setName($nomMajuscule);
            $etudiant->setPrenom($prenom);
            $etudiant->setDateNaissance($dto->dateNaissance);

            $this->save($etudiant);
            $this->em->commit();
            return $etudiant;

        } catch (\Exception $e) {
            $this->em->rollback();
            throw $e;
        }
    }
    public function getDetailJson(int $id)
    {
        $etudiant = $this->getVerifierById($id);
        $propos = $this->proposService->getVerifierById($etudiant->getPropos()->getId());
        $sexe = $this->sexeService->getVerifierById($etudiant->getSexe()->getId());
        $excludes = ['createdAt', 'deletedAt'];
        $valiny['etudiant'] = $etudiant->toArray($excludes);
        $valiny['propos'] = $propos->toArray($excludes);
        $valiny['sexe'] = $sexe->toArray($excludes);

        $ceintures = $this->viewCeinturesEtudiantsService->getByEtudiantId($id);
        $valiny['ceintures'] = $this->viewCeinturesEtudiantsService->transformerArray($ceintures, $excludes);
        
        return $valiny;
    }


    
    
}
