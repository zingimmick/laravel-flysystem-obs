<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Zing\CodingStandard\Set\RectorSetList;

return RectorConfig::configure()
    ->withPhpSets()
    ->withSets([PHPUnitSetList::PHPUNIT_CODE_QUALITY, RectorSetList::CUSTOM])
    ->withParallel()
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests', __DIR__ . '/ecs.php', __DIR__ . '/rector.php']);
