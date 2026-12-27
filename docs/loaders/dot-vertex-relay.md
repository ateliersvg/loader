---
metaTitle: 'SVG Dot vertex relay loader in PHP'
title: Dot vertex relay
description: Each dot moves to the next vertex, holds, and starts the relay again.
order: 220
---

# Dot vertex relay

Each dot moves to the next vertex, holds, and starts the relay again.

<figure class="loader-preview"><img src="../images/dot-vertex-relay.svg" alt="Each dot moves to the next vertex, holds, and starts the relay again."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-vertex-relay-variant-1.svg" alt="The dots reach their next vertex earlier in the cycle and hold there longer."><figcaption><strong>Long hold</strong><span>stagger 0.15 · 5 dots</span></figcaption></figure>
<figure><img src="../images/dot-vertex-relay-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-vertex-relay-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::vertexRelay()
    ->svg();
```

<details class="loader-variant-code"><summary>Long hold</summary>

The dots reach their next vertex earlier in the cycle and hold there longer.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::vertexRelay()
    ->stagger(0.15)
    ->dots(5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::vertexRelay()
    ->color('#528a9f')
    ->dotColor(0, '#c98642')
    ->dotColor(2, '#9c79cf')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

Runs the same motion at 1.75 times the default speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::vertexRelay()
    ->speed(1.75)
    ->svg();
```

</details>

## Options

| Setting | Default | Effect |
| --- | --- | --- |
| [Color](../customization.md#color) | `currentColor` | Override the inherited text color with `color()`. |
| [Size](../customization.md#size) | `1em × 1em` | Set the height in pixels with `size()`. Width follows the aspect ratio. |
| Motion | Four dots at normal speed | Adjust the count with `dots()` and the rate with `speed()`. Compare [settings](../customization.md#dots). |
| Dot color | Inherits the text color | Use `dotColor(index, color)`. The first dot has index 0. |
