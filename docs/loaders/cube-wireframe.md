---
metaTitle: 'SVG Cube wireframe loader in PHP'
title: Cube wireframe
description: Twelve edges turn together in a projected wireframe cube.
order: 330
---

# Cube wireframe

Twelve edges turn together in a projected wireframe cube.

<figure class="loader-preview"><img src="../images/cube-wireframe.svg" alt="Twelve edges turn together in a projected wireframe cube."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/cube-wireframe-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/cube-wireframe-variant-2.svg" alt="Cube wireframe at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/cube-wireframe-variant-3.svg" alt="Cube wireframe at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cubeWireframe()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cubeWireframe()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cubeWireframe()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::cubeWireframe()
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
| Output | Inline CSS | Use `Loader::cubeWireframe()` with [an animation mode](output-modes.md) for SMIL or a static frame. |
| Accent | `currentColor` | Set `--loader-accent` to color the secondary shape. |
