<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use Cycle\ORM\EntityManager;
use Cycle\ORM\EntityManagerInterface;
use Cycle\ORM\ORMInterface;
use Cycle\ORM\RepositoryInterface;

abstract class CycleORMRepository
{
    protected readonly RepositoryInterface $repository;
    
    protected readonly EntityManagerInterface $em;

    public function __construct(
        private readonly ORMInterface $orm,
        private readonly string|object $entity,
    ) {
        $this->repository = $this->orm->getRepository($entity);
        $this->em = new EntityManager($this->orm);
    }
}
