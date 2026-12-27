---
metaTitle: 'SVG Dot chase ring loader in PHP'
title: Dot chase ring
description: Dots chase one another around the same circular track.
order: 180
---

# Dot chase ring

Dots chase one another around the same circular track.

<figure class="loader-preview"><img src="../images/dot-chase-ring.svg" alt="Dots chase one another around the same circular track."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-chase-ring-variant-1.svg" alt="Tapers the trail and increases the spacing between dots along the orbit."><figcaption><strong>Tapered trail</strong><span>taper 0.75 · stagger 0.95</span></figcaption></figure>
<figure><img src="../images/dot-chase-ring-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-chase-ring-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::chaseRing()
    ->svg();
```

<details class="loader-variant-code"><summary>Tapered trail</summary>

Tapers the trail and increases the spacing between dots along the orbit.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::chaseRing()
    ->taper(0.75)
    ->stagger(0.95)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::chaseRing()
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

echo Loader::chaseRing()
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
