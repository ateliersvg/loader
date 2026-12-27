---
metaTitle: 'SVG Audio equalizer loader in PHP'
title: Audio equalizer
description: Five columns of cells light up in steps like an equalizer.
order: 300
---

# Audio equalizer

Five columns of cells light up in steps like an equalizer.

<figure class="loader-preview"><img src="../images/audio-equalizer.svg" alt="Five columns of cells light up in steps like an equalizer."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/audio-equalizer-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/audio-equalizer-variant-2.svg" alt="Audio equalizer at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/audio-equalizer-variant-3.svg" alt="Audio equalizer at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::audioEqualizer()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::audioEqualizer()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::audioEqualizer()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::audioEqualizer()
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
| Output | Inline CSS | Use `Loader::audioEqualizer()` with [an animation mode](output-modes.md) for SMIL or a static frame. |
| Column colors | `currentColor` | Set `--loader-palette-0` through `--loader-palette-4` to color the columns independently. |
