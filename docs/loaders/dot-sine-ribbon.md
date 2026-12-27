---
metaTitle: 'SVG Dot sine ribbon loader in PHP'
title: Dot sine ribbon
description: Dots oscillate from side to side at different phases along a vertical row.
order: 230
---

# Dot sine ribbon

Dots oscillate from side to side at different phases along a vertical row.

<figure class="loader-preview"><img src="../images/dot-sine-ribbon.svg" alt="Dots oscillate from side to side at different phases along a vertical row."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-sine-ribbon-variant-1.svg" alt="Reduces the side-to-side swing and increases the phase shift."><figcaption><strong>Narrow ribbon</strong><span>amplitude 0.2 · stagger 0.9</span></figcaption></figure>
<figure><img src="../images/dot-sine-ribbon-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-sine-ribbon-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::sineRibbon()
    ->svg();
```

<details class="loader-variant-code"><summary>Narrow ribbon</summary>

Reduces the side-to-side swing and increases the phase shift.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::sineRibbon()
    ->amplitude(0.2)
    ->stagger(0.9)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::sineRibbon()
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

echo Loader::sineRibbon()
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
