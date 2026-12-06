<?php

namespace App\Domain\Event;

interface EventPinRepositoryInterface
{
    /**
     * @return int[]
     */
    public function getAll(): array;

    public function pin(int $id): void;

    public function unpin(int $id): void;
}
