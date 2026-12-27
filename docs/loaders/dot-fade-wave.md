---
metaTitle: 'SVG Dot fade wave loader in PHP'
title: Dot fade wave
description: A wave of opacity travels along a row of fixed dots.
order: 100
---

# Dot fade wave

A wave of opacity travels along a row of fixed dots.

<figure class="loader-preview"><img src="../images/dot-fade-wave.svg" alt="A wave of opacity travels along a row of fixed dots."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-fade-wave-variant-1.svg" alt="Raises the floor and lowers the peak of the opacity wave."><figcaption><strong>Softer fade</strong><span>amplitude 0.4 · dimOpacity 0.35</span></figcaption></figure>
<figure><img src="../images/dot-fade-wave-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-fade-wave-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::fadeWave()
    ->svg();
```

<details class="loader-variant-code"><summary>Softer fade</summary>

Raises the floor and lowers the peak of the opacity wave.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::fadeWave()
    ->amplitude(0.4)
    ->dimOpacity(0.35)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::fadeWave()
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

echo Loader::fadeWave()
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
