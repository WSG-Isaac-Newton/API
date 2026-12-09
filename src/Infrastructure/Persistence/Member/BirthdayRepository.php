<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Member;

use App\Domain\DomainException\DuplicateException;
use App\Domain\Member\BirthdayRepositoryInterface;
use App\Domain\Member\Entities\Birthday;
use App\Infrastructure\Persistence\CycleORMRepository;
use Cycle\ORM\ORMInterface;
use Override;

final class BirthdayRepository extends CycleORMRepository implements BirthdayRepositoryInterface
{
    public function __construct(
        ORMInterface $orm,
    ) {
        parent::__construct($orm, Birthday::class);
    }

    #[Override]
    public function getTodays(): array
    {
        $birthdays = $this->repository->findAll();

        return $birthdays;
    }

    #[Override]
    public function create(Birthday $birthday): void
    {
        try {
            $this->em->persist($birthday);
            $this->em->run();
        } catch (\Throwable $th) {
            throw new DuplicateException;
        }
    }
}
