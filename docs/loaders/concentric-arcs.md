---
metaTitle: 'SVG Concentric arcs loader in PHP'
title: Concentric arcs
description: Three arcs turn at different speeds, with the middle arc rotating in the opposite direction.
order: 40
---

# Concentric arcs

Three arcs turn at different speeds, with the middle arc rotating in the opposite direction.

<figure class="loader-preview"><img src="../images/concentric-arcs.svg" alt="Three arcs turn at different speeds, with the middle arc rotating in the opposite direction."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/concentric-arcs-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/concentric-arcs-variant-2.svg" alt="Concentric arcs at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/concentric-arcs-variant-3.svg" alt="Concentric arcs at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::concentricArcs()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::concentricArcs()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::concentricArcs()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::concentricArcs()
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
