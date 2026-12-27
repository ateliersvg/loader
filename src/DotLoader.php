<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

enum DotLoader: string
{
    case DotScalePulse = 'dot-scale-pulse';
    case DotFadeWave = 'dot-fade-wave';
    case DotCaterpillar = 'dot-caterpillar';
    case DotPulseTrain = 'dot-pulse-train';
    case DotLeapfrog = 'dot-leapfrog';
    case DotWeaveShuttle = 'dot-weave-shuttle';
    case DotAccordion = 'dot-accordion';
    case DotCascadeDrop = 'dot-cascade-drop';
    case DotOrbitPulse = 'dot-orbit-pulse';
    case DotChaseRing = 'dot-chase-ring';
    case DotStarburst = 'dot-starburst';
    case DotCrossWeave = 'dot-cross-weave';
    case DotPolygonMorph = 'dot-polygon-morph';
    case DotVertexRelay = 'dot-vertex-relay';
    case DotSineRibbon = 'dot-sine-ribbon';
    case DotLemniscate = 'dot-lemniscate';
}
