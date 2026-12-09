<?php

declare(strict_types=1);

namespace App\Domain\Member\Entities;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Table\Index;
use DateTime;
use DateTimeImmutable;

#[Entity(database: 'member', table: 'rfid')]
#[Index(columns: ['rfid'], unique: true)]
class RfidRegistration
{
    private function __construct(
        #[Column(type: 'primary')]
        private ?int $id,
        
        #[Column(type: 'string')]
        public string $rfid,

        #[Column(type: 'int')]
        public int $memberId,

        #[Column(type: 'boolean', default: false)]
        public bool $isActivated,

        #[Column(type: 'string', nullable: true)]
        public ?string $activationTokenHash,

        #[Column(type: 'datetime', nullable: true)]
        public ?DateTimeImmutable $activationTokenValidUntil,

        #[Column(type: 'datetime')]
        public DateTimeImmutable $registeredAt,

        #[Column(type: 'datetime')]
        public DateTimeImmutable $lastUsedAt,
    ) {}

    public static function createUnactivated(
        string $rfid,
        int $memberId,
        string $activationTokenHash,
        DateTimeImmutable $activationTokenValidUntil,
    ): RfidRegistration {
        return new self(
            id: null,
            rfid: $rfid,
            memberId: $memberId,
            isActivated: false,
            activationTokenHash: $activationTokenHash,
            activationTokenValidUntil: $activationTokenValidUntil,
            registeredAt: new DateTimeImmutable(),
            lastUsedAt: new DateTimeImmutable(),
        );
    }
}
