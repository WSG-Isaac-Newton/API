<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Event;

use App\Domain\DomainException\DuplicateException;
use App\Domain\Event\EventPin;
use App\Domain\Event\EventPinRepositoryInterface;
use Cycle\Database\DatabaseInterface;
use Cycle\Database\Exception\StatementException\ConstrainException;
use Cycle\ORM\EntityManager;
use Cycle\ORM\EntityManagerInterface;
use Cycle\ORM\ORMInterface;
use Cycle\ORM\RepositoryInterface;
use Override;

final class EventPinRepository implements EventPinRepositoryInterface
{
    /** @var \Cycle\ORM\Select\Repository $repository */
    private readonly RepositoryInterface $repository;

    private readonly EntityManagerInterface $em;

    public function __construct(
        private readonly DatabaseInterface $database,
        private readonly ORMInterface $orm,

    ) {
        $this->repository = $this->orm->getRepository(EventPin::class);
        $this->em = new EntityManager($this->orm);
    }

    #[Override]
    public function getAll(): array
    {
        $pins = $this->repository->findAll();

        return array_map(fn(EventPin $pin): int => $pin->getEventId(), $pins);
    }

    #[Override]
    public function pin(int $id): void
    {
        $pin = new EventPin($id);

        $this->em->persist($pin);

        try {
            $this->em->run();
        } catch (ConstrainException $th) {
            throw new DuplicateException();
        }
    }

    #[Override]
    public function unpin(int $id): void
    {
        $pin = $this->repository->findOne(['eventId' => $id]);

        if ($pin !== null)
        {
            $this->em->delete($pin);
            $this->em->run();
        }
    }
}
