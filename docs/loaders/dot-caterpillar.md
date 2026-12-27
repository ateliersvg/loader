---
metaTitle: 'SVG Dot caterpillar loader in PHP'
title: Dot caterpillar
description: The dots swell and shift along the row in succession.
order: 110
---

# Dot caterpillar

The dots swell and shift along the row in succession.

<figure class="loader-preview"><img src="../images/dot-caterpillar.svg" alt="The dots swell and shift along the row in succession."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-caterpillar-variant-1.svg" alt="Uses five dots and brings them closer together."><figcaption><strong>Five tighter dots</strong><span>5 dots · gap 0.2</span></figcaption></figure>
<figure><img src="../images/dot-caterpillar-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-caterpillar-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::caterpillar()
    ->svg();
```

<details class="loader-variant-code"><summary>Five tighter dots</summary>

Uses five dots and brings them closer together.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::caterpillar()
    ->dots(5)
    ->gap(0.2)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::caterpillar()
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

echo Loader::caterpillar()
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
