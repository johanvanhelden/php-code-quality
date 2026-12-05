<?php

declare(strict_types=1);

use Rector\Configuration\RectorConfigBuilder;

/** @var RectorConfigBuilder $config */
$config = include __DIR__ . '/../rules/rector.php';

return $config;
