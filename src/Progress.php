<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

enum Progress
{
    case Ring;
    case Bar;
    case Segments;
    case Polygon;
}
