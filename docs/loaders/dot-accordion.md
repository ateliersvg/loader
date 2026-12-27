---
metaTitle: 'SVG Dot accordion loader in PHP'
title: Dot accordion
description: A row of dots opens from the center and contracts again.
order: 150
---

# Dot accordion

A row of dots opens from the center and contracts again.

<figure class="loader-preview"><img src="../images/dot-accordion.svg" alt="A row of dots opens from the center and contracts again."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-accordion-variant-1.svg" alt="Limits how far the dots spread and slows the cycle."><figcaption><strong>Compact opening</strong><span>amplitude 0.25 · speed 0.75</span></figcaption></figure>
<figure><img src="../images/dot-accordion-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-accordion-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::accordion()
    ->svg();
```

<details class="loader-variant-code"><summary>Compact opening</summary>

Limits how far the dots spread and slows the cycle.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::accordion()
    ->amplitude(0.25)
    ->speed(0.75)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::accordion()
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

echo Loader::accordion()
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
