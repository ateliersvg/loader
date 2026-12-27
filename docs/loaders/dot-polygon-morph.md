---
metaTitle: 'SVG Dot polygon morph loader in PHP'
title: Dot polygon morph
description: A rotating polygon of dots contracts toward its center and opens again.
order: 210
---

# Dot polygon morph

A rotating polygon of dots contracts toward its center and opens again.

<figure class="loader-preview"><img src="../images/dot-polygon-morph.svg" alt="A rotating polygon of dots contracts toward its center and opens again."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-polygon-morph-variant-1.svg" alt="Uses five vertices and a deeper inward contraction."><figcaption><strong>Five-point polygon</strong><span>5 dots · amplitude 0.9</span></figcaption></figure>
<figure><img src="../images/dot-polygon-morph-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-polygon-morph-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::polygonMorph()
    ->svg();
```

<details class="loader-variant-code"><summary>Five-point polygon</summary>

Uses five vertices and a deeper inward contraction.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::polygonMorph()
    ->dots(5)
    ->amplitude(0.9)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::polygonMorph()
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

echo Loader::polygonMorph()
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
