---
metaTitle: 'SVG Dot cascade drop loader in PHP'
title: Dot cascade drop
description: Dots fall into view and leave below the row, one after another.
order: 160
---

# Dot cascade drop

Dots fall into view and leave below the row, one after another.

<figure class="loader-preview"><img src="../images/dot-cascade-drop.svg" alt="Dots fall into view and leave below the row, one after another."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-cascade-drop-variant-1.svg" alt="Shortens the vertical travel and uses five dots."><figcaption><strong>Short drop</strong><span>amplitude 0.25 · 5 dots</span></figcaption></figure>
<figure><img src="../images/dot-cascade-drop-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-cascade-drop-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cascadeDrop()
    ->svg();
```

<details class="loader-variant-code"><summary>Short drop</summary>

Shortens the vertical travel and uses five dots.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cascadeDrop()
    ->amplitude(0.25)
    ->dots(5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cascadeDrop()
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

echo Loader::cascadeDrop()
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
