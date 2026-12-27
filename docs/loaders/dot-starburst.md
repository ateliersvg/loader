---
metaTitle: 'SVG Dot starburst loader in PHP'
title: Dot starburst
description: Dots spread out from the center and fade at the end of their travel.
order: 190
---

# Dot starburst

Dots spread out from the center and fade at the end of their travel.

<figure class="loader-preview"><img src="../images/dot-starburst.svg" alt="Dots spread out from the center and fade at the end of their travel."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-starburst-variant-1.svg" alt="Five dots fan out over a shorter distance."><figcaption><strong>Short burst</strong><span>amplitude 0.25 · 5 dots</span></figcaption></figure>
<figure><img src="../images/dot-starburst-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-starburst-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::starburst()
    ->svg();
```

<details class="loader-variant-code"><summary>Short burst</summary>

Five dots fan out over a shorter distance.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::starburst()
    ->amplitude(0.25)
    ->dots(5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::starburst()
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

echo Loader::starburst()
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
