<?php

declare(strict_types=1);

namespace App\Domain\Member;

interface BirthdayRepositoryInterface
{
    /**
     * @return Birthday[]
     */
    public function getTodays(): array;

    public function create(Birthday $birthday): void;
}
