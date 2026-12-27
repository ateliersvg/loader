---
metaTitle: 'SVG Corner chase loader in PHP'
title: Corner chase
description: Two rounded blocks chase one another around the corners of a square.
order: 340
---

# Corner chase

Two rounded blocks chase one another around the corners of a square.

<figure class="loader-preview"><img src="../images/corner-chase.svg" alt="Two rounded blocks chase one another around the corners of a square."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/corner-chase-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/corner-chase-variant-2.svg" alt="Corner chase at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/corner-chase-variant-3.svg" alt="Corner chase at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cornerChase()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cornerChase()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cornerChase()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cornerChase()
    ->speed(2)
    ->svg();
```

</details>

## Options

| Setting | Default | Effect |
| --- | --- | --- |
| [Color](../customization.md#color) | `currentColor` | Override the inherited text color with `color()`. |
| [Speed](../customization.md#speed) | `1` | Multiply the animation rate by a value from `0.25` to `2.5`. |
| [Size](../customization.md#size) | `1em × 1em` | Set the height in pixels with `size()`. Width follows the aspect ratio. |
| Accent | `currentColor` | Set `--loader-accent` to color the secondary shape. |
