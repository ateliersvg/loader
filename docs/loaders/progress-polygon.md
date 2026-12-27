---
metaTitle: 'SVG Progress polygon loader in PHP'
title: Progress polygon
description: A dash travels around the four sides of a diamond.
order: 80
---

# Progress polygon

A dash travels around the four sides of a diamond.

<figure class="loader-preview"><img src="../images/progress-polygon.svg" alt="A dash travels around the four sides of a diamond."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/progress-polygon-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/progress-polygon-variant-2.svg" alt="Progress polygon at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/progress-polygon-variant-3.svg" alt="Progress polygon at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressPolygon()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressPolygon()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressPolygon()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressPolygon()
    ->speed(2)
    ->svg();
```

</details>

## Measured progress

Pass a fraction from 0 to 1 to `value()`. This upload moves from 25% to 65% and stops.

<figure class="loader-preview"><img src="../images/progress-polygon-measured.svg" alt="Upload at 65%"></figure>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressPolygon()
    ->value(0.65, label: 'Upload', from: 0.25)
    ->svg();
```

The inline SVG exposes the label and percentage to assistive technology.
Use `from: null` to show the current value immediately.

## Options

| Setting | Default | Effect |
| --- | --- | --- |
| [Color](../customization.md#color) | `currentColor` | Override the inherited text color with `color()`. |
| [Speed](../customization.md#speed) | `1` | Multiply the animation rate by a value from `0.25` to `2.5`. |
| [Size](../customization.md#size) | `1em × 1em` | Set the height in pixels with `size()`. Width follows the aspect ratio. |
| `value()` | none | Loop until you supply a fraction between 0 and 1. |
| `label` | `Progress` | Name the operation for screen readers. |
| `from` | `0` | Set the starting fraction for the transition. |
