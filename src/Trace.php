<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

enum Trace
{
    case InfinityLoop;
    case Lissajous;
    case TrefoilKnot;
    case RoseCurve;
}
