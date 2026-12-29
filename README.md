<h1 align="center">Atelier Loader</h1>

<p align="center">Create animated SVG loaders in PHP.</p>

<p align="center">
  <img alt="PHP Version" src="https://img.shields.io/badge/PHP-8.3%2B-9676d3?labelColor=14141c">
  <img alt="Tests" src="https://img.shields.io/github/actions/workflow/status/ateliersvg/loader/CI.yml?branch=main&label=Tests&labelColor=14141c&color=9676d3">
  <img alt="PHPUnit" src="https://img.shields.io/badge/PHPUnit-12%20%7C%2013-9676d3?labelColor=14141c">
  <img alt="PHPStan" src="https://img.shields.io/badge/PHPStan-max-9676d3?labelColor=14141c">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-9676d3?labelColor=14141c">
</p>

Choose from [36 animations](#loaders), including spinning rings, equalizers and progress bars.<br>
Inline loaders inherit your text color and respect reduced motion preferences.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::ring()
    ->size(32)
    ->svg();
```

## Installation

```bash
composer require atelier/loader
```

Requires PHP 8.3 or later. Composer installs `atelier/svg`.

## Motion

```php
use Atelier\Svg\Loader\Loader;

echo Loader::weaveShuttle()
    ->dots(5)
    ->speed(0.7)
    ->amplitude(0.8)
    ->svg();
```

All 36 loaders share [style and motion settings](docs/customization.md).
Use `svg()` for inline markup or `document()` to edit the result with Atelier SVG.

## Measured progress

Four loaders can show a percentage. For example, animate an upload from 25% to 65%.

```php
use Atelier\Svg\Loader\Loader;

echo Loader::progressBar()
    ->value(0.65, label: 'Upload', from: 0.25)
    ->svg();
```

The [progress bar](docs/loaders/progress-bar.md#measured-progress) exposes its value to screen readers.
Omit `value()` to loop.

## Loaders

Select a design to see its PHP example and animated variants.

### Spinners

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/ring.md"><img src="docs/images/ring.svg" width="150" alt="A rounded arc rotates around a faint circular track."><br>Ring</a></td>
    <td align="center" width="25%"><a href="docs/loaders/elastic-ring.md"><img src="docs/images/elastic-ring.svg" width="150" alt="The arc grows and contracts as it rotates."><br>Elastic ring</a></td>
    <td align="center" width="25%"><a href="docs/loaders/radial-ticks.md"><img src="docs/images/radial-ticks.svg" width="150" alt="Twelve strokes fade in sequence around an open center."><br>Radial ticks</a></td>
    <td align="center" width="25%"><a href="docs/loaders/concentric-arcs.md"><img src="docs/images/concentric-arcs.svg" width="150" alt="Three arcs turn at different speeds, with the middle arc rotating in the opposite direction."><br>Concentric arcs</a></td>
  </tr>
</table>

### Progress

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/progress-bar.md"><img src="docs/images/progress-bar.svg" width="150" alt="A short stroke sweeps across a horizontal track and fades before repeating."><br>Progress bar</a></td>
    <td align="center" width="25%"><a href="docs/loaders/progress-segments.md"><img src="docs/images/progress-segments.svg" width="150" alt="Five equal segments brighten in sequence along a horizontal track."><br>Progress segments</a></td>
    <td align="center" width="25%"><a href="docs/loaders/progress-ring.md"><img src="docs/images/progress-ring.svg" width="150" alt="Two dashes travel around a circular track."><br>Progress ring</a></td>
    <td align="center" width="25%"><a href="docs/loaders/progress-polygon.md"><img src="docs/images/progress-polygon.svg" width="150" alt="A dash travels around the four sides of a diamond."><br>Progress polygon</a></td>
  </tr>
</table>

### Dots

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/dot-scale-pulse.md"><img src="docs/images/dot-scale-pulse.svg" width="150" alt="A row of dots grows and fades in a staggered pulse."><br>Scale pulse</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-fade-wave.md"><img src="docs/images/dot-fade-wave.svg" width="150" alt="A wave of opacity travels along a row of fixed dots."><br>Fade wave</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-caterpillar.md"><img src="docs/images/dot-caterpillar.svg" width="150" alt="The dots swell and shift along the row in succession."><br>Caterpillar</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-pulse-train.md"><img src="docs/images/dot-pulse-train.svg" width="150" alt="The dots lift off the baseline in a staggered pulse."><br>Pulse train</a></td>
  </tr>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/dot-leapfrog.md"><img src="docs/images/dot-leapfrog.svg" width="150" alt="Each dot hops over the row and cycles back through it."><br>Leapfrog</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-weave-shuttle.md"><img src="docs/images/dot-weave-shuttle.svg" width="150" alt="One dot weaves through the row and back while the others make room."><br>Weave shuttle</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-accordion.md"><img src="docs/images/dot-accordion.svg" width="150" alt="A row of dots opens from the center and contracts again."><br>Accordion</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-cascade-drop.md"><img src="docs/images/dot-cascade-drop.svg" width="150" alt="Dots fall into view and leave below the row, one after another."><br>Cascade drop</a></td>
  </tr>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/dot-orbit-pulse.md"><img src="docs/images/dot-orbit-pulse.svg" width="150" alt="A ring of dots rotates while each dot changes size and opacity."><br>Orbit pulse</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-chase-ring.md"><img src="docs/images/dot-chase-ring.svg" width="150" alt="Dots chase one another around the same circular track."><br>Chase ring</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-starburst.md"><img src="docs/images/dot-starburst.svg" width="150" alt="Dots spread out from the center and fade at the end of their travel."><br>Starburst</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-cross-weave.md"><img src="docs/images/dot-cross-weave.svg" width="150" alt="Dots cross through the center along intersecting axes."><br>Cross weave</a></td>
  </tr>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/dot-polygon-morph.md"><img src="docs/images/dot-polygon-morph.svg" width="150" alt="A rotating polygon of dots contracts toward its center and opens again."><br>Polygon morph</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-vertex-relay.md"><img src="docs/images/dot-vertex-relay.svg" width="150" alt="Each dot moves to the next vertex, holds, and starts the relay again."><br>Vertex relay</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-sine-ribbon.md"><img src="docs/images/dot-sine-ribbon.svg" width="150" alt="Dots oscillate from side to side at different phases along a vertical row."><br>Sine ribbon</a></td>
    <td align="center" width="25%"><a href="docs/loaders/dot-lemniscate.md"><img src="docs/images/dot-lemniscate.svg" width="150" alt="Dots follow the same figure-eight path at different points in the loop."><br>Lemniscate</a></td>
  </tr>
</table>

### Loops

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/infinity-loop.md"><img src="docs/images/infinity-loop.svg" width="150" alt="A dash follows the two lobes of an infinity sign."><br>Infinity loop</a></td>
    <td align="center" width="25%"><a href="docs/loaders/lissajous.md"><img src="docs/images/lissajous.svg" width="150" alt="A dash follows a closed 2:3 Lissajous curve."><br>Lissajous</a></td>
    <td align="center" width="25%"><a href="docs/loaders/trefoil-knot.md"><img src="docs/images/trefoil-knot.svg" width="150" alt="A dash follows a three-lobed knot through its crossing points."><br>Trefoil knot</a></td>
    <td align="center" width="25%"><a href="docs/loaders/rose-curve.md"><img src="docs/images/rose-curve.svg" width="150" alt="A dash traces a three-petal polar curve."><br>Rose curve</a></td>
  </tr>
</table>

### Signals

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/wave-bars.md"><img src="docs/images/wave-bars.svg" width="150" alt="Five vertical bars rise and fall in a staggered wave."><br>Wave bars</a></td>
    <td align="center" width="25%"><a href="docs/loaders/audio-equalizer.md"><img src="docs/images/audio-equalizer.svg" width="150" alt="Five columns of cells light up in steps like an equalizer."><br>Audio equalizer</a></td>
    <td align="center" width="25%"><a href="docs/loaders/morse-signal.md"><img src="docs/images/morse-signal.svg" width="150" alt="Alternating short and long marks brighten in sequence."><br>Morse signal</a></td>
    <td align="center" width="25%"><a href="docs/loaders/barcode-scan.md"><img src="docs/images/barcode-scan.svg" width="150" alt="A vertical scan line sweeps back and forth across a row of bars."><br>Barcode scan</a></td>
  </tr>
</table>

### Mechanical

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/loaders/cube-wireframe.md"><img src="docs/images/cube-wireframe.svg" width="150" alt="Twelve edges turn together in a projected wireframe cube."><br>Cube wireframe</a></td>
    <td align="center" width="25%"><a href="docs/loaders/corner-chase.md"><img src="docs/images/corner-chase.svg" width="150" alt="Two rounded blocks chase one another around the corners of a square."><br>Corner chase</a></td>
    <td align="center" width="25%"><a href="docs/loaders/metronome.md"><img src="docs/images/metronome.svg" width="150" alt="A weighted arm swings around a fixed pivot."><br>Metronome</a></td>
    <td align="center" width="25%"><a href="docs/loaders/nested-squares.md"><img src="docs/images/nested-squares.svg" width="150" alt="Three squares rotate from a shared center at staggered phases."><br>Nested squares</a></td>
  </tr>
</table>

## Documentation

- [Embed your first loader](docs/getting-started.md)
- [Browse the animated examples](docs/loaders/index.md)
- [Adjust colors, spacing and motion](docs/customization.md)
- [Show measured progress](docs/loaders/progress-bar.md#measured-progress)
- [Choose an output mode](docs/loaders/output-modes.md)

[Atelier SVG website](https://ateliersvg.com/)

## Contributing

[Report a bug or suggest a feature](https://github.com/ateliersvg/loader/issues/new)
or [open a pull request](https://github.com/ateliersvg/loader/pulls).

Run the checks before submitting a change.

```bash
composer qa
```

Please add tests for your changes and update the documentation where needed.

## License

Atelier Loader is released under the [MIT License](LICENSE).
