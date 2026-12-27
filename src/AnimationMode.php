<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

enum AnimationMode
{
    case Css;
    case Smil;
    case Static;
}
