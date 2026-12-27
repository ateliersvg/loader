<?php

declare(strict_types=1);

use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\Loader;

require dirname(__DIR__).'/vendor/autoload.php';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atelier Loader dot catalog</title>
    <style>
        body { max-width: 64rem; margin: 3rem auto; padding: 0 1rem; font: 1rem system-ui; color-scheme: light dark; }
        main { display: grid; grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr)); gap: 1rem; }
        figure { display: grid; justify-items: center; gap: .75rem; margin: 0; padding: 1.25rem .5rem; border: 1px solid GrayText; }
        svg { font-size: 2rem; }
        figcaption { font-size: .875rem; overflow-wrap: anywhere; }
    </style>
</head>
<body>
<h1>Atelier Loader dot catalog</h1>
<main>
    <?php foreach (DotLoader::cases() as $loader) { ?>
        <figure>
            <?php echo Loader::dots($loader)->toString(); ?>
            <figcaption><?php echo $loader->name; ?></figcaption>
        </figure>
    <?php } ?>
</main>
</body>
</html>
