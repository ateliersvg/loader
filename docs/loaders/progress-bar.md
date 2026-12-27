---
metaTitle: 'SVG Progress bar loader in PHP'
title: Progress bar
description: A short stroke sweeps across a horizontal track and fades before repeating.
order: 50
---

# Progress bar

A short stroke sweeps across a horizontal track and fades before repeating.

<figure class="loader-preview"><img src="../images/progress-bar.svg" alt="A short stroke sweeps across a horizontal track and fades before repeating."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/progress-bar-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/progress-bar-variant-2.svg" alt="Progress bar at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/progress-bar-variant-3.svg" alt="Progress bar at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressBar()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressBar()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressBar()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressBar()
    ->speed(2)
    ->svg();
```

</details>

## Measured progress

Pass a fraction from 0 to 1 to `value()`. This upload moves from 25% to 65% and stops.

<figure class="loader-preview"><img src="../images/progress-bar-measured.svg" alt="Upload at 65%"></figure>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressBar()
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
| [Size](../customization.md#size) | `8em × 1em` | Set the height in pixels with `size()`. Width follows the aspect ratio. |
| `value()` | none | Loop until you supply a fraction between 0 and 1. |
| `label` | `Progress` | Name the operation for screen readers. |
| `from` | `0` | Set the starting fraction for the transition. |
