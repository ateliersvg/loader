---
metaTitle: 'SVG Dot leapfrog loader in PHP'
title: Dot leapfrog
description: Each dot hops over the row and cycles back through it.
order: 130
---

# Dot leapfrog

Each dot hops over the row and cycles back through it.

<figure class="loader-preview"><img src="../images/dot-leapfrog.svg" alt="Each dot hops over the row and cycles back through it."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-leapfrog-variant-1.svg" alt="Uses three dots and raises the leap."><figcaption><strong>High leap</strong><span>3 dots · amplitude 1</span></figcaption></figure>
<figure><img src="../images/dot-leapfrog-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-leapfrog-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::leapfrog()
    ->svg();
```

<details class="loader-variant-code"><summary>High leap</summary>

Uses three dots and raises the leap.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::leapfrog()
    ->dots(3)
    ->amplitude(1)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::leapfrog()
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

echo Loader::leapfrog()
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
