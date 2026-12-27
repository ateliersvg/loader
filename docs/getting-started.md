---
title: Getting started
description: Render a looping SVG spinner in PHP.
order: 10
---

# Getting started

## Install

Atelier Loader requires PHP 8.3 or later. Install it with `composer require atelier/loader`, which pulls in `atelier/svg`.

## Render a ring

Save this PHP script as `examples/ring.php` in your project.

```php
<?php

declare(strict_types=1);

use Atelier\Svg\Loader\Loader;

require dirname(__DIR__).'/vendor/autoload.php';

echo Loader::ring()
    ->svg(), PHP_EOL;
```

```bash
php examples/ring.php > ring.svg
```

Open `ring.svg` in a browser to see the animation.

![A rotating arc on a circular track](images/ring.svg)

## Use it inline

The ring uses `currentColor` and inherits the surrounding text color when
embedded inline. Pair it with a loading label so assistive technology can
announce the status. The arc stays still when the viewer prefers reduced motion.

## Show progress

For a known total, pass a fraction to `value()`. This [progress ring](loaders/progress-ring.md#measured-progress) fills to 65%.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressRing()
    ->value(0.65, label: 'Upload')
    ->svg();
```

## Edit the SVG

Use `document()` to add an ID or edit the SVG before embedding it.
Each call creates a fresh Atelier SVG document.

```php
use Atelier\Svg\Loader\Loader;

$document = Loader::radialTicks()
    ->size(32)
    ->document();

$document
    ->getRootElement()
    ?->setId('sync-indicator');

echo $document->toString();
```

## Animate dots

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
    ->dots(5)
    ->speed(0.7)
    ->amplitude(0.8)
    ->svg();
```

Compare the [motion settings](customization.md) or choose a different design in the [loader gallery](loaders/index.md).
