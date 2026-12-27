---
title: Customization
description: Compare size, color, spacing, opacity and motion across the SVG loader families in PHP.
order: 25
sidebar_toc: true
---

# Customization

Choose a [loader](loaders/index.md) and chain settings in PHP. Each change returns a new animation.
Use `svg()` for markup or `document()` to edit the SVG with Atelier SVG.
With reduced motion enabled, the previews stay still.

## Color

Inline loaders inherit the text color. Use `color()` to override it.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-spinner.svg" alt="Radial ticks in teal"><figcaption><strong>Spinner</strong></figcaption></figure>
<figure><img src="images/custom-trace.svg" alt="Infinity loop in teal"><figcaption><strong>Trace</strong></figcaption></figure>
<figure><img src="images/custom-signal.svg" alt="Wave bars in teal"><figcaption><strong>Signal</strong></figcaption></figure>
</div>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::radialTicks()
    ->color('#16857e')
    ->svg();
```

To share settings, pass the same `Style` to several loaders. Calling `style()` replaces the current style.
Chain individual settings after it to override them.

```php
use Atelier\Svg\Loader\Loader;
use Atelier\Svg\Loader\Style;

$style = new Style(color: '#16857e', size: 32);

echo Loader::ring()
    ->style($style)
    ->svg();

echo Loader::waveBars()
    ->style($style)
    ->opacity(0.6)
    ->svg();
```

Use `dotColor(0, 'orange')` to change the first dot in PHP. Positions run from 0 to 4. Only visible dots use their assigned colors.
In CSS, set `--loader-color` for the whole row or `--loader-accent` for the first dot.
Individual colors from `--loader-palette-0` to `--loader-palette-4` take priority.
See [Weave shuttle](loaders/dot-weave-shuttle.md) for a multicolor example.

## Size

`size()` sets the SVG height in pixels. Square loaders stay square. Bars and segments keep their 8:1 aspect ratio.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-size-0.svg" alt="Metronome, 20 px"><figcaption><strong>Small</strong><span>20 px</span></figcaption></figure>
<figure><img src="images/custom-size-1.svg" alt="Metronome, 36 px"><figcaption><strong>Medium</strong><span>36 px</span></figcaption></figure>
<figure><img src="images/custom-size-2.svg" alt="Metronome, 60 px"><figcaption><strong>Large</strong><span>60 px</span></figcaption></figure>
</div>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
    ->size(36)
    ->color('#16857e')
    ->opacity(0.8)
    ->svg();
```

## Opacity

Use `opacity(0.6)` to fade the whole SVG.
Values range from 0 (invisible) to 1 (opaque).

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-opacity-0.svg" alt="Concentric arcs, 25%"><figcaption><strong>Faint</strong><span>25%</span></figcaption></figure>
<figure><img src="images/custom-opacity-1.svg" alt="Concentric arcs, 60%"><figcaption><strong>Translucent</strong><span>60%</span></figcaption></figure>
<figure><img src="images/custom-opacity-2.svg" alt="Concentric arcs, 100%"><figcaption><strong>Opaque</strong><span>100%</span></figcaption></figure>
</div>

### Dimming

`dimOpacity()` sets the minimum opacity in [Fade wave](loaders/dot-fade-wave.md). The default is 0.2.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-dimopacity-0.svg" alt="Fade wave, disappear"><figcaption><strong>Disappear</strong><span>0%</span></figcaption></figure>
<figure><img src="images/custom-dimopacity-1.svg" alt="Fade wave, fade out"><figcaption><strong>Fade out</strong><span>20%</span></figcaption></figure>
<figure><img src="images/custom-dimopacity-2.svg" alt="Fade wave, stay visible"><figcaption><strong>Stay visible</strong><span>65%</span></figcaption></figure>
</div>

## Thickness

`thickness(0.5)` keeps the original stroke width. Compare the same [Infinity loop](loaders/infinity-loop.md) from 0 to 1.
For filled designs, thickness changes the weight of the dots, bars or cells.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-thickness-0.svg" alt="Infinity loop, 0"><figcaption><strong>Thin</strong><span>0</span></figcaption></figure>
<figure><img src="images/custom-thickness-1.svg" alt="Infinity loop, 0.5"><figcaption><strong>Regular</strong><span>0.5</span></figcaption></figure>
<figure><img src="images/custom-thickness-2.svg" alt="Infinity loop, 1"><figcaption><strong>Heavy</strong><span>1</span></figcaption></figure>
</div>

## Spacing

`gap()` runs from 0 to 1. In [Audio equalizer](loaders/audio-equalizer.md) it adjusts the space between cells while the grid stays the same size.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-gap-0.svg" alt="Audio equalizer, 0"><figcaption><strong>Tight</strong><span>0</span></figcaption></figure>
<figure><img src="images/custom-gap-1.svg" alt="Audio equalizer, 0.5"><figcaption><strong>Regular</strong><span>0.5</span></figcaption></figure>
<figure><img src="images/custom-gap-2.svg" alt="Audio equalizer, 1"><figcaption><strong>Wide</strong><span>1</span></figcaption></figure>
</div>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::audioEqualizer()
    ->gap(0.8)
    ->svg();
```

On traces, the gap is the unlit part of the path.
Elastic ring, cube wireframe, metronome and continuous progress indicators have no spacing control.

## Speed

Use `speed()` to change the animation rate for any loader.
The multiplier ranges from 0.25 to 2.5 and defaults to 1.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-speed-0.svg" alt="Weave shuttle, half speed"><figcaption><strong>Half speed</strong><span>speed(0.5)</span></figcaption></figure>
<figure><img src="images/custom-speed-1.svg" alt="Weave shuttle, normal speed"><figcaption><strong>Normal speed</strong><span>speed(1)</span></figcaption></figure>
<figure><img src="images/custom-speed-2.svg" alt="Weave shuttle, double speed"><figcaption><strong>Double speed</strong><span>speed(2)</span></figcaption></figure>
</div>

For example, double the speed of [Barcode scan](loaders/barcode-scan.md).

```php
use Atelier\Svg\Loader\Loader;

echo Loader::barcodeScan()
    ->speed(2)
    ->svg();
```

## Timing

In [Cascade drop](loaders/dot-cascade-drop.md), `stagger()` sets the delay between dots. At 0 they drop together. The default is 0.7. Use `stagger(0)` to synchronize elements that normally start in sequence, such as the equalizer columns.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-stagger-0.svg" alt="Cascade drop, together"><figcaption><strong>Together</strong><span>stagger(0)</span></figcaption></figure>
<figure><img src="images/custom-stagger-1.svg" alt="Cascade drop, in sequence"><figcaption><strong>In sequence</strong><span>stagger(0.7)</span></figcaption></figure>
<figure><img src="images/custom-stagger-2.svg" alt="Cascade drop, further apart"><figcaption><strong>Further apart</strong><span>stagger(1)</span></figcaption></figure>
</div>

## Easing

In [Sine ribbon](loaders/dot-sine-ribbon.md), `linearity()` controls how much the dots slow down at each turn. The default is 0.45. At 1 they travel at a constant speed.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-linearity-0.svg" alt="Sine ribbon, strong easing"><figcaption><strong>Strong easing</strong><span>linearity(0)</span></figcaption></figure>
<figure><img src="images/custom-linearity-1.svg" alt="Sine ribbon, gentle easing"><figcaption><strong>Gentle easing</strong><span>linearity(0.45)</span></figcaption></figure>
<figure><img src="images/custom-linearity-2.svg" alt="Sine ribbon, constant speed"><figcaption><strong>Constant speed</strong><span>linearity(1)</span></figcaption></figure>
</div>

## Dots

[Weave shuttle](loaders/dot-weave-shuttle.md) with three, four or five dots. The default is four.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-dots-0.svg" alt="Weave shuttle, three dots"><figcaption><strong>Three dots</strong><span>dots(3)</span></figcaption></figure>
<figure><img src="images/custom-dots-1.svg" alt="Weave shuttle, four dots"><figcaption><strong>Four dots</strong><span>dots(4)</span></figcaption></figure>
<figure><img src="images/custom-dots-2.svg" alt="Weave shuttle, five dots"><figcaption><strong>Five dots</strong><span>dots(5)</span></figcaption></figure>
</div>

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
    ->dots(5)
    ->speed(0.7)
    ->amplitude(0.8)
    ->svg();
```

## Amplitude

`amplitude()` sets how high the dots jump in [Pulse train](loaders/dot-pulse-train.md). In [Fade wave](loaders/dot-fade-wave.md) it changes the peak opacity. The default is 0.7.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-amplitude-0.svg" alt="Pulse train, low bounce"><figcaption><strong>Low bounce</strong><span>amplitude(0)</span></figcaption></figure>
<figure><img src="images/custom-amplitude-1.svg" alt="Pulse train, medium bounce"><figcaption><strong>Medium bounce</strong><span>amplitude(0.7)</span></figcaption></figure>
<figure><img src="images/custom-amplitude-2.svg" alt="Pulse train, high bounce"><figcaption><strong>High bounce</strong><span>amplitude(1)</span></figcaption></figure>
</div>

## Taper

In [Chase ring](loaders/dot-chase-ring.md), `taper()` shrinks each dot along the trail. At 0 (the default) all dots have the same size. At 1 the last dot has half the radius of the first.

<div class="loader-variants loader-comparison">
<figure><img src="images/custom-taper-0.svg" alt="Chase ring, equal sizes"><figcaption><strong>Equal sizes</strong><span>taper(0)</span></figcaption></figure>
<figure><img src="images/custom-taper-1.svg" alt="Chase ring, narrowing trail"><figcaption><strong>Narrowing trail</strong><span>taper(0.5)</span></figcaption></figure>
<figure><img src="images/custom-taper-2.svg" alt="Chase ring, strong taper"><figcaption><strong>Strong taper</strong><span>taper(1)</span></figcaption></figure>
</div>
