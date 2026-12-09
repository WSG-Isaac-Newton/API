<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Member;

use App\Domain\DomainException\DuplicateException;
use App\Domain\DomainException\InvalidException;
use App\Domain\DomainException\NotFoundException;
use App\Domain\Member\Entities\RfidRegistration;
use App\Domain\Member\RfidRepositoryInterface;
use App\Infrastructure\Persistence\CycleORMRepository;
use Cycle\ORM\ORMInterface;
use DateTimeImmutable;
use Override;

final class RfidRepository extends CycleORMRepository implements RfidRepositoryInterface
{
    public function __construct(
        ORMInterface $orm,
    ) {
        parent::__construct($orm, RfidRegistration::class);
    }

    #[Override]
    public function get(string $rfid): RfidRegistration
    {
        /** @var RfidRegistration */
        $registration = $this->repository->findOne(['rfid' => $rfid]);

        if (is_null($registration))
            throw new NotFoundException();

        $registration->lastUsedAt = new DateTimeImmutable;
        $this->persist($registration);

        return $registration;
    }

    #[Override]
    public function add(RfidRegistration $registration): RfidRegistration
    {
        $this->clear($registration->rfid);
        $this->persist($registration);
        
        return $registration;
    }

    #[Override]
    public function activate(string $token): RfidRegistration
    {
        $activationTokenHash = hash('sha256', $token);

        /** @var RfidRegistration */
        $registration = $this->repository->findOne(['activation_token_hash' => $activationTokenHash]);

        if (is_null($registration))
            throw new NotFoundException();

        if ($registration->isActivated)
            throw new DuplicateException();

        if (is_null($registration->activationTokenValidUntil) || $registration->activationTokenValidUntil < new DateTimeImmutable())
            throw new InvalidException();

        $registration->isActivated = true;
        $registration->activationTokenValidUntil = null;

        $this->persist($registration);

        return $registration;
    }

    #[Override]
    public function clear(string $rfid): void
    {
        /** @var RfidRegistration[] */
        $registrations = $this->repository->findAll(['rfid' => $rfid]);

        if (empty($registrations))
            return;

        foreach ($registrations as $r) {
            $this->em->delete($r);
        }
        
        $this->em->run();
    }

    private function persist(RfidRegistration $registration): void
    {
        $this->em->persist($registration);
        $this->em->run();
    }
}
