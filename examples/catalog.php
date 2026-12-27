<?php

declare(strict_types=1);

use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\Loader;
use Atelier\Svg\Loader\Mechanical;
use Atelier\Svg\Loader\Progress;
use Atelier\Svg\Loader\Signal;
use Atelier\Svg\Loader\Spinner;
use Atelier\Svg\Loader\Trace;

require dirname(__DIR__).'/vendor/autoload.php';

$families = [
    'Spinners' => Spinner::cases(),
    'Progress' => Progress::cases(),
    'Dots' => DotLoader::cases(),
    'Loops' => Trace::cases(),
    'Signals' => Signal::cases(),
    'Mechanical' => Mechanical::cases(),
];

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atelier Loader catalog</title>
    <style>
        body { max-width: 62rem; margin: 3rem auto; padding: 0 1rem; font: 1rem system-ui; color-scheme: light dark; }
        section { margin-block: 2rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr)); gap: 1rem; }
        figure { display: grid; justify-items: center; gap: .75rem; margin: 0; padding: 1rem .5rem; border: 1px solid GrayText; }
        .sample { display: grid; place-items: center; font-size: 1.25rem; min-height: 2rem; }
        figcaption { font-size: .875rem; overflow-wrap: anywhere; }
    </style>
</head>
<body>
<h1>Atelier Loader catalog</h1>
<?php foreach ($families as $family => $designs) { ?>
    <section>
        <h2><?php echo $family; ?></h2>
        <div class="grid">
            <?php foreach ($designs as $design) { ?>
                <?php
                $document = match (true) {
                    $design instanceof Spinner => Loader::spinner($design),
                    $design instanceof DotLoader => Loader::dots($design),
                    $design instanceof Trace => Loader::trace($design),
                    $design instanceof Signal => Loader::signal($design),
                    $design instanceof Mechanical => Loader::mechanical($design),
                    $design instanceof Progress => Loader::progress($design),
                };
                ?>
                <figure>
                    <div class="sample"><?php echo $document->toString(); ?></div>
                    <figcaption><?php echo $design->name; ?></figcaption>
                </figure>
            <?php } ?>
        </div>
    </section>
<?php } ?>
</body>
</html>
