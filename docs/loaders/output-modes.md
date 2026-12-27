---
title: Output modes
description: Render CubeWireframe and AudioEqualizer as inline CSS, standalone SMIL, or static SVG.
order: 380
---

# Output modes

CubeWireframe and AudioEqualizer accept an animation mode. CSS is the default
for inline SVG. It honors the viewer's reduced-motion preference.

| Mode | Output |
| --- | --- |
| `AnimationMode::Css` | SVG with an embedded CSS animation |
| `AnimationMode::Smil` | SVG with native animation elements, suitable for a separate SVG image |
| `AnimationMode::Static` | A fixed frame suitable for a reduced-motion alternative |

```php
use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\Loader;

echo Loader::cubeWireframe(AnimationMode::Smil)
    ->svg();
```

When using SMIL, select the static output in your application for viewers who
prefer reduced motion. Provide a text label in the surrounding UI when the
loader communicates a loading state.
