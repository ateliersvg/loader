---
metaTitle: 'SVG Dot weave shuttle loader in PHP'
title: Dot weave shuttle
description: One dot weaves through the row and back while the others make room.
order: 140
---

# Dot weave shuttle

One dot weaves through the row and back while the others make room.

<figure class="loader-preview"><img src="../images/dot-weave-shuttle.svg" alt="One dot weaves through the row and back while the others make room."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/dot-weave-shuttle-variant-1.svg" alt="The shuttle crosses five positions at a slower pace."><figcaption><strong>Slow, five-dot weave</strong><span>5 dots · speed 0.7</span></figcaption></figure>
<figure><img src="../images/dot-weave-shuttle-variant-2.svg" alt="The first dot is orange and the third is purple. The other dots are blue."><figcaption><strong>Dot colors</strong><span>Three colors</span></figcaption></figure>
<figure><img src="../images/dot-weave-shuttle-variant-3.svg" alt="Runs the same motion at 1.75 times the default speed."><figcaption><strong>Fast</strong><span>1.75× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
    ->svg();
```

<details class="loader-variant-code"><summary>Slow, five-dot weave</summary>

The shuttle crosses five positions at a slower pace.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
    ->dots(5)
    ->speed(0.7)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Dot colors</summary>

The first dot is orange and the third is purple. The other dots are blue.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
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

echo Loader::weaveShuttle()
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
