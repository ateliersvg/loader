---
metaTitle: 'SVG Dot cross weave loader in PHP'
title: Dot cross weave
description: Dots cross through the center along intersecting axes.
order: 200
---

# Dot cross weave

Dots cross through the center along intersecting axes.

<figure class="loader-preview"><img src="../images/dot-cross-weave.svg" alt="Dots cross through the center along intersecting axes."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-cross-weave-variant-1.svg" alt="Slows the crossing and brings the endpoints closer to the center."><figcaption><strong>Slow crossing</strong><span>speed 0.65 · amplitude 0.4</span></figcaption></figure>
<figure><img src="../images/dot-cross-weave-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-cross-weave-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::crossWeave()
    ->svg();
```

<details class="loader-variant-code"><summary>Slow crossing</summary>

Slows the crossing and brings the endpoints closer to the center.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::crossWeave()
    ->speed(0.65)
    ->amplitude(0.4)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::crossWeave()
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

echo Loader::crossWeave()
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
