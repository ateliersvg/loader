---
metaTitle: 'SVG Dot orbit pulse loader in PHP'
title: Dot orbit pulse
description: A ring of dots rotates while each dot changes size and opacity.
order: 170
---

# Dot orbit pulse

A ring of dots rotates while each dot changes size and opacity.

<figure class="loader-preview"><img src="../images/dot-orbit-pulse.svg" alt="A ring of dots rotates while each dot changes size and opacity."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-orbit-pulse-variant-1.svg" alt="Uses three dots with a brighter minimum during each pulse."><figcaption><strong>Three brighter dots</strong><span>3 dots · dimOpacity 0.4</span></figcaption></figure>
<figure><img src="../images/dot-orbit-pulse-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-orbit-pulse-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::orbitPulse()
    ->svg();
```

<details class="loader-variant-code"><summary>Three brighter dots</summary>

Uses three dots with a brighter minimum during each pulse.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::orbitPulse()
    ->dots(3)
    ->dimOpacity(0.4)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::orbitPulse()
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

echo Loader::orbitPulse()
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
