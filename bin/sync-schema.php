<?php

declare(strict_types=1);

use Cycle\Annotated;
use Cycle\Annotated\Locator\TokenizerEmbeddingLocator;
use Cycle\Annotated\Locator\TokenizerEntityLocator;
use Cycle\Database\DatabaseProviderInterface;
use Cycle\Schema;
use DI\ContainerBuilder;
use Spiral\Tokenizer;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$containerBuilder = new ContainerBuilder();

$settings = require __DIR__ . '/../app/settings.php';
$settings($containerBuilder);

$dependencies = require __DIR__ . '/../app/dependencies.php';
$dependencies($containerBuilder);

$container = $containerBuilder->build();

$dbal = $container->get(DatabaseProviderInterface::class);

$classLocator = (new Tokenizer\Tokenizer(
    new Tokenizer\Config\TokenizerConfig([
        'directories' => [__DIR__ . '/../src/Domain/Member/Entities'],
    ])
))->classLocator();

$schema = (new Schema\Compiler())->compile(
    new Schema\Registry($dbal),
    [
        new Schema\Generator\ResetTables(),
        new Annotated\Embeddings(
            new TokenizerEmbeddingLocator($classLocator)
        ),
        new Annotated\Entities(
            new TokenizerEntityLocator($classLocator)
        ),
        new Annotated\TableInheritance(),
        new Annotated\MergeColumns(),
        new Schema\Generator\GenerateRelations(),
        new Schema\Generator\GenerateModifiers(),
        new Schema\Generator\ValidateEntities(),
        new Schema\Generator\RenderTables(),
        new Schema\Generator\RenderRelations(),
        new Schema\Generator\RenderModifiers(),
        new Schema\Generator\ForeignKeys(),
        new Annotated\MergeIndexes(),
        new Schema\Generator\SyncTables(),
        new Schema\Generator\GenerateTypecast(),
    ]
);

$orm = new Cycle\ORM\ORM(
    new Cycle\ORM\Factory($dbal),
    new Cycle\ORM\Schema($schema)
);
