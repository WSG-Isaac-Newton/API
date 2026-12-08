<?php

declare(strict_types=1);

namespace App\Domain\Member;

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
     * @throws never
     */
    public function activate(string $rfid): RfidRegistration;

    /**
     * @throws never
     */
    public function clear(string $rfid): void;
}
