<?php

declare(strict_types=1);

use Atelier\Svg\Loader\Loader;

require dirname(__DIR__).'/vendor/autoload.php';

echo Loader::ring()
    ->svg(), PHP_EOL;
