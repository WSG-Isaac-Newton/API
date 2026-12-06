<?php

declare(strict_types=1);

use App\Application\Settings\Settings;
use App\Application\Settings\SettingsInterface;
use DI\ContainerBuilder;
use Monolog\Logger;

return function (ContainerBuilder $containerBuilder) {

    // Global Settings Object
    $containerBuilder->addDefinitions([
        SettingsInterface::class => function () {
            return new Settings([
                'timezone' => $_ENV['TIMEZONE'] ?? 'UTC',
                'displayErrorDetails' => filter_var($_ENV['DEBUG'], FILTER_VALIDATE_BOOLEAN), // Should be set to false in production
                'logError'            => false,
                'logErrorDetails'     => false,
                'logger' => [
                    'name' => 'slim-app',
                    'path' => isset($_ENV['docker']) ? 'php://stdout' : __DIR__ . '/../logs/app.log',
                    'level' => Logger::DEBUG,
                ],
                'db' => [
                    'default' => [
                        'driver'   => $_ENV['DB_DRIVER'] ?? 'mysql',
                        'host'     => $_ENV['DB_HOST'] ?? 'localhost',
                        'database' => $_ENV['DB_DATABASE'] ?? 'api',
                        'username' => $_ENV['DB_USERNAME'] ?? 'root',
                        'password' => $_ENV['DB_PASSWORD'] ?? '',
                    ],
                    'poll' => [
                        'driver'   => $_ENV['DB_POLL_DRIVER'] ?? $_ENV['DB_DRIVER'],
                        'host'     => $_ENV['DB_POLL_HOST'] ?? $_ENV['DB_HOST'],
                        'database' => $_ENV['DB_POLL_DATABASE'] ?? 'poll',
                        'username' => $_ENV['DB_POLL_USERNAME'] ?? $_ENV['DB_USERNAME'],
                        'password' => $_ENV['DB_POLL_PASSWORD'] ?? $_ENV['DB_PASSWORD'],
                    ],
                    'event' => [
                        'driver'   => $_ENV['DB_EVENT_DRIVER'] ?? $_ENV['DB_DRIVER'],
                        'host'     => $_ENV['DB_EVENT_HOST'] ?? $_ENV['DB_HOST'],
                        'database' => $_ENV['DB_EVENT_DATABASE'] ?? 'event',
                        'username' => $_ENV['DB_EVENT_USERNAME'] ?? $_ENV['DB_USERNAME'],
                        'password' => $_ENV['DB_EVENT_PASSWORD'] ?? $_ENV['DB_PASSWORD'],
                    ],
                    'birthday' => [
                        'driver'   => $_ENV['DB_BIRTHDAY_DRIVER'] ?? $_ENV['DB_DRIVER'],
                        'host'     => $_ENV['DB_BIRTHDAY_HOST'] ?? $_ENV['DB_HOST'],
                        'database' => $_ENV['DB_BIRTHDAY_DATABASE'] ?? 'birthday',
                        'username' => $_ENV['DB_BIRTHDAY_USERNAME'] ?? $_ENV['DB_USERNAME'],
                        'password' => $_ENV['DB_BIRTHDAY_PASSWORD'] ?? $_ENV['DB_PASSWORD'],
                    ],
                ],
            ]);
        }
    ]);
};
