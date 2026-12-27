---
metaTitle: 'SVG Dot scale pulse loader in PHP'
title: Dot scale pulse
description: A row of dots grows and fades in a staggered pulse.
order: 90
---

# Dot scale pulse

A row of dots grows and fades in a staggered pulse.

<figure class="loader-preview"><img src="../images/dot-scale-pulse.svg" alt="A row of dots grows and fades in a staggered pulse."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-scale-pulse-variant-1.svg" alt="Keeps the dots larger and brighter at the bottom of the pulse."><figcaption><strong>Softer pulse</strong><span>amplitude 0.3 · dimOpacity 0.4</span></figcaption></figure>
<figure><img src="../images/dot-scale-pulse-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-scale-pulse-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::scalePulse()
    ->svg();
```

<details class="loader-variant-code"><summary>Softer pulse</summary>

Keeps the dots larger and brighter at the bottom of the pulse.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::scalePulse()
    ->amplitude(0.3)
    ->dimOpacity(0.4)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::scalePulse()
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

echo Loader::scalePulse()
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
