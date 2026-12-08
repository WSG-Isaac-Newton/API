<?php

declare(strict_types=1);

use App\Domain\Auth\BasicAuthRepository;
use App\Domain\Directory\EventQueueRepository;
use App\Domain\Event\EventPinRepositoryInterface;
use App\Domain\Member\BirthdayRepositoryInterface;
use App\Domain\Member\RfidRepositoryInterface;
use App\Domain\Poll\PollRepositoryInterface;
use App\Domain\Poll\VoteRepositoryInterface;
use App\Infrastructure\Persistence\Auth\PdoBasicAuthRepository;
use App\Infrastructure\Persistence\Directory\PdoEventQueueRepository;
use App\Infrastructure\Persistence\Event\EventPinRepository;
use App\Infrastructure\Persistence\Member\BirthdayRepository;
use App\Infrastructure\Persistence\Member\RfidRepository;
use App\Infrastructure\Persistence\Poll\PollRepository;
use App\Infrastructure\Persistence\Poll\VoteRepository;
use DI\ContainerBuilder;

return function (ContainerBuilder $containerBuilder) {
    $containerBuilder->addDefinitions([
        BasicAuthRepository::class => \DI\autowire(PdoBasicAuthRepository::class),
        EventQueueRepository::class => \DI\autowire(PdoEventQueueRepository::class),
        PollRepositoryInterface::class => \DI\autowire(PollRepository::class)->constructorParameter('database', \DI\get('db.poll')),
        VoteRepositoryInterface::class => \DI\autowire(VoteRepository::class)->constructorParameter('database', \DI\get('db.poll')),
        EventPinRepositoryInterface::class => \DI\autowire(EventPinRepository::class)->constructorParameter('database', \DI\get('db.event')),
        BirthdayRepositoryInterface::class => \DI\autowire(BirthdayRepository::class),
        RfidRepositoryInterface::class => \DI\autowire(RfidRepository::class),
    ]);
};
