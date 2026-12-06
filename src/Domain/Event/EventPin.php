<?php

declare(strict_types=1);

namespace App\Domain\Event;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Override;

#[Entity(database: 'event',table: 'pins')]
class EventPin implements \JsonSerializable
{
    public function __construct(
        #[Column(type: "int")]
        private int $eventId,
        
        #[Column(type: "primary")]
        private ?int $id = null,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getEventId(): int
    {
        return $this->eventId;
    }

    #[Override]
    public function jsonSerialize(): mixed
    {
        return $this->getEventId();
    }
}
