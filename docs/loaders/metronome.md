---
metaTitle: 'SVG Metronome loader in PHP'
title: Metronome
description: A weighted arm swings around a fixed pivot.
order: 350
---

# Metronome

A weighted arm swings around a fixed pivot.

<figure class="loader-preview"><img src="../images/metronome.svg" alt="A weighted arm swings around a fixed pivot."></figure>

## Variants

<div class="loader-variants">
<figure><img src="../images/metronome-variant-1.svg" alt="Set the SVG color to blue at normal speed."><figcaption><strong>Blue</strong><span>1× speed</span></figcaption></figure>
<figure><img src="../images/metronome-variant-2.svg" alt="Metronome at half speed"><figcaption><strong>Slow</strong><span>0.5× speed</span></figcaption></figure>
<figure><img src="../images/metronome-variant-3.svg" alt="Metronome at double speed"><figcaption><strong>Fast</strong><span>2× speed</span></figcaption></figure>
</div>

## Example

```php
use Atelier\Svg\Loader\Loader;

echo Loader::metronome()
    ->svg();
```

<details class="loader-variant-code"><summary>Blue</summary>

Set the SVG color to blue at normal speed.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::metronome()
    ->color('#427fa1')
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Slow</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::metronome()
    ->speed(0.5)
    ->svg();
```

</details>

<details class="loader-variant-code"><summary>Fast</summary>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::metronome()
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
