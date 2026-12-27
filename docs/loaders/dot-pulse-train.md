---
metaTitle: 'SVG Dot pulse train loader in PHP'
title: Dot pulse train
description: The dots lift off the baseline in a staggered pulse.
order: 120
---

# Dot pulse train

The dots lift off the baseline in a staggered pulse.

<figure class="loader-preview"><img src="../images/dot-pulse-train.svg" alt="The dots lift off the baseline in a staggered pulse."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-pulse-train-variant-1.svg" alt="Keeps the rise low and spreads the pulses farther apart."><figcaption><strong>Shallow lift</strong><span>amplitude 0.25 · stagger 0.95</span></figcaption></figure>
<figure><img src="../images/dot-pulse-train-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-pulse-train-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::pulseTrain()
    ->svg();
```

<details class="loader-variant-code"><summary>Shallow lift</summary>

Keeps the rise low and spreads the pulses farther apart.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::pulseTrain()
    ->amplitude(0.25)
    ->stagger(0.95)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::pulseTrain()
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

echo Loader::pulseTrain()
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
