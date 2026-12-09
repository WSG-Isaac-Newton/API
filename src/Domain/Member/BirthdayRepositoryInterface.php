<?php

declare(strict_types=1);

namespace App\Domain\Member;

use App\Domain\Member\Entities\Birthday;

interface BirthdayRepositoryInterface
{
    /**
     * @return Birthday[]
     */
    public function getTodays(): array;

    public function create(Birthday $birthday): void;
}
