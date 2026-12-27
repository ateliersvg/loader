---
metaTitle: 'SVG Dot lemniscate loader in PHP'
title: Dot lemniscate
description: Dots follow the same figure-eight path at different points in the loop.
order: 240
---

# Dot lemniscate

Dots follow the same figure-eight path at different points in the loop.

<figure class="loader-preview"><img src="../images/dot-lemniscate.svg" alt="Dots follow the same figure-eight path at different points in the loop."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-lemniscate-variant-1.svg" alt="Increases the vertical travel and tapers the trailing dots."><figcaption><strong>Tall figure eight</strong><span>amplitude 1 · taper 0.65</span></figcaption></figure>
<figure><img src="../images/dot-lemniscate-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-lemniscate-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::lemniscate()
    ->svg();
```

<details class="loader-variant-code"><summary>Tall figure eight</summary>

Increases the vertical travel and tapers the trailing dots.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::lemniscate()
    ->amplitude(1)
    ->taper(0.65)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::lemniscate()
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

echo Loader::lemniscate()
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
