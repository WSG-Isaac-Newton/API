<?php

declare(strict_types=1);

namespace App\Domain\Member;

use App\Domain\DomainException\DuplicateException;
use App\Domain\DomainException\InvalidException;
use App\Domain\DomainException\NotFoundException;
use App\Domain\Member\Entities\RfidRegistration;

interface RfidRepositoryInterface
{
    /**
     * @throws NotFoundException
     */
    public function get(string $rfid): RfidRegistration;

    /**
     * @throws never
     */
    public function add(RfidRegistration $registration): RfidRegistration;

    /**
     * @throws DuplicateException
     * @throws InvalidException
     * @throws NotFoundException
     */
    public function activate(string $token): RfidRegistration;

    /**
     * @throws never
     */
    public function clear(string $rfid): void;
}
