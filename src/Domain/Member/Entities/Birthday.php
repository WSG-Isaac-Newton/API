<?php

declare(strict_types=1);

namespace App\Domain\Member\Entities;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Table\Index;
use DateTimeImmutable;

#[Entity(database: 'member', table: 'birthdays')]
#[Index(columns: ['member_id'], unique: true)]
class Birthday
{
    public function __construct(
        #[Column(type: "int")]
        private int $memberId,

        #[Column(type: "date")]
        private DateTimeImmutable $dateOfBirth,

        #[Column(type: "primary")]
        private ?int $id = null,
    ) {}

    public function getMemberId(): int
    {
        return $this->memberId;
    }

    public function getDateOfBirth(): DateTimeImmutable
    {
        return $this->dateOfBirth;
    }
}
